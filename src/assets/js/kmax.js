(function () {
	var toneAccent = {
		green: [38, 225, 132],
		blue: [39, 199, 255],
		orange: [255, 122, 69],
		cyan: [19, 215, 230],
		lime: [140, 255, 102],
		sky: [25, 183, 255],
	};

	function parseCssColor(value) {
		value = String( value ).trim();

		var hex = value.match( /^#([0-9a-f]{3}|[0-9a-f]{6})$/i );
		if (hex) {
			var raw = hex[1];
			if (raw.length === 3) {
				raw = raw.split( '' ).map(
					function (char) {
						return char + char; }
				).join( '' );
			}

			return [
			parseInt( raw.slice( 0, 2 ), 16 ),
			parseInt( raw.slice( 2, 4 ), 16 ),
			parseInt( raw.slice( 4, 6 ), 16 ),
			];
		}

		var match = value.match( /rgba?\(([^)]+)\)/i );
		if ( ! match) {
			return null;
		}

		var channels = match[1].split( ',' ).slice( 0, 3 ).map(
			function (channel) {
				return parseFloat( channel.trim() );
			}
		);

		if (channels.length !== 3 || channels.some(
			function (channel) {
				return isNaN( channel ); }
		)) {
			return null;
		}

		return channels;
	}

	function linearChannel(value) {
		value /= 255;
		return value <= 0.03928 ? value / 12.92 : Math.pow( (value + 0.055) / 1.055, 2.4 );
	}

	function relativeLuminance(r, g, b) {
		return 0.2126 * linearChannel( r ) + 0.7152 * linearChannel( g ) + 0.0722 * linearChannel( b );
	}

	function contrastRatio(a, b) {
		var l1      = relativeLuminance( a[0], a[1], a[2] );
		var l2      = relativeLuminance( b[0], b[1], b[2] );
		var lighter = Math.max( l1, l2 );
		var darker  = Math.min( l1, l2 );
		return (lighter + 0.05) / (darker + 0.05);
	}

	function colorDistance(a, b) {
		var dr = a[0] - b[0];
		var dg = a[1] - b[1];
		var db = a[2] - b[2];
		return Math.sqrt( dr * dr + dg * dg + db * db );
	}

	function getToneKey(thumb) {
		for (var key in toneAccent) {
			if (Object.prototype.hasOwnProperty.call( toneAccent, key ) && thumb.classList.contains( 'tone-' + key )) {
				return key;
			}
		}
		return 'green';
	}

	function getBadgeColor(thumb) {
		var computed = window.getComputedStyle( thumb );
		return parseCssColor( computed.getPropertyValue( '--badge-color' ) ) || toneAccent[getToneKey( thumb )];
	}

	function shouldUseInverseBadge(img, thumb) {
		var width      = img.naturalWidth;
		var height     = img.naturalHeight;
		var badgeColor = getBadgeColor( thumb );

		if ( ! width || ! height) {
			return false;
		}

		var canvas       = document.createElement( 'canvas' );
		var sourceWidth  = Math.max( 1, Math.round( width * 0.28 ) );
		var sourceHeight = Math.max( 1, Math.round( height * 0.28 ) );
		var sampleWidth  = 18;
		var sampleHeight = Math.max( 18, Math.round( (sourceHeight / sourceWidth) * sampleWidth ) );

		canvas.width  = sampleWidth;
		canvas.height = sampleHeight;

		var context = canvas.getContext( '2d', { willReadFrequently: true } );
		if ( ! context) {
			return false;
		}

		try {
			context.drawImage( img, 0, 0, sourceWidth, sourceHeight, 0, 0, sampleWidth, sampleHeight );
			var data  = context.getImageData( 0, 0, sampleWidth, sampleHeight ).data;
			var total = 0;
			var count = 0;
			var red   = 0;
			var green = 0;
			var blue  = 0;

			for (var y = 0; y < sampleHeight; y++) {
				for (var x = 0; x < sampleWidth; x++) {
					if (x < 2 && y < 2) {
						continue;
					}
					var idx   = (y * sampleWidth + x) * 4;
					var alpha = data[idx + 3];
					if (alpha < 128) {
						continue;
					}
					var r  = data[idx];
					var g  = data[idx + 1];
					var b  = data[idx + 2];
					total += relativeLuminance( r, g, b );
					red   += r;
					green += g;
					blue  += b;
					count += 1;
				}
			}

			if ( ! count) {
				return false;
			}

			var avg            = [red / count, green / count, blue / count];
			var avgLuma        = total / count;
			var badgeContrast  = contrastRatio( avg, badgeColor );
			var accentDistance = colorDistance( avg, badgeColor );

			if (avgLuma > 0.68) {
				return true;
			}

			if (accentDistance < 96 && badgeContrast < 4.0) {
				return true;
			}

			if (avgLuma > 0.48 && badgeContrast < 2.4) {
				return true;
			}

			return false;
		} catch (_err) {
			return false;
		}
	}

	function updateThumb(thumb) {
		var img = thumb.querySelector( '.thumb img' );
		if ( ! img) {
			return;
		}

		var applyTone = function () {
			if (shouldUseInverseBadge( img, thumb )) {
				thumb.classList.add( 'is-cover-light' );
			} else {
				thumb.classList.remove( 'is-cover-light' );
			}
		};

		if (img.complete && img.naturalWidth > 0) {
			applyTone();
			return;
		}

		img.addEventListener( 'load', applyTone, { once: true } );
	}

	function init() {
		var thumbs = document.querySelectorAll( '.post-card .thumb' );
		thumbs.forEach( updateThumb );
	}

	if (document.readyState === 'loading') {
		document.addEventListener( 'DOMContentLoaded', init, { once: true } );
	} else {
		init();
	}
})();

/* ── Footer terminal widgets ── */
(function () {
	var commands = [
	{ cmd: 'journalctl -xe', desc: '当服务挂掉时，先问问日志怎么说。' },
	{ cmd: 'find / -name "*.log" -mtime +30 -delete', desc: '清理 30 天前的日志文件，磁盘空间告急时的救命命令。' },
	{ cmd: 'htop -u www-data', desc: '只看 Web 进程在干什么，排除无关噪音。' },
	{ cmd: 'ss -tlnp | grep :443', desc: '谁在监听 HTTPS 端口？一眼看清进程归属。' },
	{ cmd: 'git reflog', desc: '误删分支、误 reset 之后的后悔药。' },
	{ cmd: 'docker system df', desc: 'Docker 占了多少磁盘？镜像、容器、卷一目了然。' },
	{ cmd: 'tail -f /var/log/nginx/access.log | grep 404', desc: '实时追踪站点的 404 请求，发现失效链接。' },
	{ cmd: 'lsof +D /var/www', desc: '哪些进程正在占用网站目录的文件？' },
	{ cmd: 'curl -I https://www.kuddy.cn', desc: '快速检查响应头，确认站点是否在线。' },
	{ cmd: 'ps aux --sort=-%mem | head', desc: '内存被谁吃光了？按内存用量排序。' },
	{ cmd: 'df -hT | grep -v tmpfs', desc: '磁盘还剩多少空间？只看真实文件系统。' },
	{ cmd: 'netstat -anp | grep ESTABLISHED', desc: '当前有哪些活跃的网络连接？排查异常连接。' },
	{ cmd: 'strace -p $(pgrep -f nginx) -e trace=network', desc: '跟踪进程的网络调用，定位诡异的连接问题。' },
	{ cmd: 'echo "console.log(\\"hello world\\")" | node', desc: '不用打开文件，快速验证一段 JS 代码。' },
	];

	window.swapRandomCommand = function () {
		var container = document.getElementById( 'term-random-cmd' );
		if ( ! container) {
			return;
		}

		var currentCmd  = container.querySelector( '.term-prompt' );
		var currentDesc = container.querySelector( '.term-desc' );
		if ( ! currentCmd || ! currentDesc) {
			return;
		}

		var text      = currentCmd.textContent.replace( '$ ', '' );
		var available = commands.filter(
			function (c) {
				return c.cmd !== text; }
		);
		if ( ! available.length) {
			available = commands;
		}

		var pick                = available[Math.floor( Math.random() * available.length )];
		currentCmd.textContent  = '$ ' + pick.cmd;
		currentDesc.textContent = pick.desc;
	};

	function escapeHtml(str) {
		var div = document.createElement( 'div' );
		div.appendChild( document.createTextNode( str ) );
		return div.innerHTML;
	}

	window.handleTerminal = function (e) {
		e.preventDefault();
		var input  = document.getElementById( 'term-input' );
		var output = document.getElementById( 'term-output' );
		if ( ! input || ! output) {
			return false;
		}

		var val     = input.value.trim().toLowerCase();
		var rawVal  = input.value;
		input.value = '';

		if ( ! val) {
			return false;
		}

		var result;
		switch (val) {
			case 'help':
				result = '<div class="term-line"><span class="term-cyan">可用命令：</span></div>' +
				'<div class="term-line term-muted">  help    — 显示此帮助</div>' +
				'<div class="term-line term-muted">  fortune — 随机技术鸡汤</div>' +
				'<div class="term-line term-muted">  whoami  — 你是谁？</div>' +
				'<div class="term-line term-muted">  date    — 服务器时间</div>' +
				'<div class="term-line term-muted">  uptime  — 假装在运行 uptime</div>' +
				'<div class="term-line term-muted">  clear   — 清屏</div>' +
				'<div class="term-line term-muted">  rm -rf  — 别试这个 😈</div>';
			break;
			case 'fortune':
				var fortunes = [
				'早起的鸟儿有虫吃，早起的程序员……有 bug 要修。',
				'世界上有两个地方：一个是生产环境，一个是测试环境。',
				'如果你认为没有问题，那问题就藏在别处。',
				'代码能跑就不要动 —— 每个运维的墓志铭。',
				'注释是写给自己的情书，三个月后就不再记得当初的爱。',
				'99% 的问题，重启解决；剩下 1%，换个方式重启。',
				'不要重复造轮子 —— 除非你造得更好。',
				'最难的 bug 往往是最蠢的拼写错误。',
				];
				result       = '<div class="term-line">' + fortunes[Math.floor( Math.random() * fortunes.length )] + '</div>';
			break;
			case 'whoami':
				result = '<div class="term-line">root of all evil (and this blog)</div>';
			break;
			case 'date':
				var now = new Date();
				result  = '<div class="term-line">' + now.toLocaleString( 'zh-CN', { timeZone: 'Asia/Shanghai' } ) + ' CST</div>';
			break;
			case 'uptime':
				result = '<div class="term-line">' + Math.floor( Math.random() * 999 ) + ' days, ' +
				Math.floor( Math.random() * 24 ) + ':' +
				String( Math.floor( Math.random() * 60 ) ).padStart( 2, '0' ) + ':' +
				String( Math.floor( Math.random() * 60 ) ).padStart( 2, '0' ) +
				'  up,  1 user,  load average: 0.' + Math.floor( Math.random() * 10 ) +
				', 0.' + Math.floor( Math.random() * 20 ) + ', 0.' + Math.floor( Math.random() * 30 ) + '</div>';
			break;
			case 'clear':
				output.innerHTML = '<div class="term-line"><span class="term-cyan">K-MAX Terminal</span></div>' +
				'<div class="term-line term-muted">type <span class="term-cyan">help</span> 开始摸鱼</div>';
			return false;
			case 'rm -rf':
			case 'rm -rf /':
				result = '<div class="term-line" style="color:#ef5b55">Nice try. 你的磁盘谢谢你。</div>';
			break;
			default:
				result = '<div class="term-line term-muted">bash: ' + escapeHtml( rawVal ) + ': command not found. 试试 <span class="term-cyan">help</span></div>';
			break;
		}

		output.innerHTML = result;
		return false;
	};
})();

/* ── Code block language detection ── */
(function () {
	function detectLanguage(codeBox) {
		var code = codeBox.querySelector('code');
		if (!code) {
			return null;
		}

		// Check for language class (e.g., language-php, lang-php)
		var classList = code.className || '';
		var langMatch = classList.match(/(?:language-|lang-)(\w+)/i);
		if (langMatch) {
			return langMatch[1].toLowerCase();
		}

		// Check for data-lang attribute
		if (code.hasAttribute('data-lang')) {
			return code.getAttribute('data-lang').toLowerCase();
		}

		// Check parent pre element
		var pre = codeBox.querySelector('pre');
		if (pre) {
			var preClass = pre.className || '';
			var preMatch = preClass.match(/(?:language-|lang-)(\w+)/i);
			if (preMatch) {
				return preMatch[1].toLowerCase();
			}
		}

		return null;
	}

	function applyLanguageColors() {
		var codeBoxes = document.querySelectorAll('.code-box');
		codeBoxes.forEach(function (box) {
			var lang = detectLanguage(box);
			if (lang) {
				box.setAttribute('data-lang', lang);
			}
		});
	}

	// Check if language colors are enabled
	var isLangColorsEnabled = document.body.classList.contains('lang-colors-enabled');

	function init() {
		if (isLangColorsEnabled) {
			applyLanguageColors();
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init, { once: true });
	} else {
		init();
	}
})();
