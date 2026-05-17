(function () {
	var toneAccent = {
		// 基础配色.
		green: [38, 225, 132],
		blue: [39, 199, 255],
		orange: [255, 122, 69],
		cyan: [19, 215, 230],
		lime: [140, 255, 102],
		sky: [25, 183, 255],
		// 技术语言配色.
		php: [119, 123, 180],
		python: [55, 118, 171],
		javascript: [247, 223, 30],
		typescript: [49, 120, 198],
		vue: [66, 184, 131],
		react: [97, 218, 251],
		go: [0, 173, 216],
		rust: [222, 165, 132],
		java: [248, 152, 32],
		ruby: [204, 52, 45],
		swift: [240, 81, 56],
		kotlin: [127, 82, 255],
		mysql: [0, 117, 143],
		postgresql: [51, 103, 145],
		redis: [220, 56, 45],
		mongodb: [71, 162, 72],
		docker: [36, 150, 237],
		kubernetes: [50, 108, 229],
		nginx: [0, 150, 57],
		linux: [252, 198, 36],
		ubuntu: [233, 84, 32],
		aws: [255, 153, 0],
		azure: [0, 120, 212],
		gcp: [66, 133, 244],
		git: [240, 80, 50],
		api: [19, 215, 230],
		graphql: [229, 53, 171],
		shell: [137, 224, 81],
		wechat: [7, 193, 96],
		alibaba: [255, 106, 0],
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

	/**
	 * 在指定字号下将文本拆成最多 maxLines 行.
	 * 优先在自然断点（空格、连字符、CJK 边界）处换行，
	 * 找不到合适断点时按视觉宽度硬切。
	 * 超出 maxLines 时最后一行追加省略号。
	 *
	 * @param {string} text     原始文本.
	 * @param {number} maxW     单行最大宽度(px).
	 * @param {number} maxLines 最大行数.
	 * @param {CanvasRenderingContext2D} ctx canvas 上下文.
	 * @return {string[]} 拆行后的文本数组.
	 */
	function wrapText( text, maxW, maxLines, ctx ) {
		if ( ctx.measureText( text ).width <= maxW ) {
			return [ text ];
		}

		// 收集候选断点位置（空格、连字符、CJK 字符边界）.
		var breakPoints = [];
		for ( var i = 1; i < text.length; i++ ) {
			var ch = text[ i ];
			var prev = text[ i - 1 ];
			// 空格后断行.
			if ( prev === ' ' ) {
				breakPoints.push( i );
			}
			// 连字符后断行.
			else if ( prev === '-' || prev === '–' || prev === '—' ) {
				breakPoints.push( i );
			}
			// CJK 字符前后均可断行（当前字符是 CJK 或前一个字符是 CJK）.
			else if ( /[一-鿿㐀-䶿豈-﫿]/.test( ch ) ||
			          /[一-鿿㐀-䶿豈-﫿]/.test( prev ) ) {
				breakPoints.push( i );
			}
		}

		var lines = [];
		var start = 0;

		for ( var lineIdx = 0; lineIdx < maxLines; lineIdx++ ) {
			var remaining = text.substring( start );
			if ( ctx.measureText( remaining ).width <= maxW ) {
				lines.push( remaining );
				return lines;
			}

			// 还有剩余行可用时，找最远的能放下的断点.
			if ( lineIdx < maxLines - 1 ) {
				var best = -1;
				for ( var b = 0; b < breakPoints.length; b++ ) {
					if ( breakPoints[ b ] <= start ) {
						continue;
					}
					var candidate = text.substring( start, breakPoints[ b ] );
					if ( ctx.measureText( candidate ).width <= maxW ) {
						best = breakPoints[ b ];
					} else {
						break;
					}
				}

				if ( best > start ) {
					lines.push( text.substring( start, best ).replace( /\s+$/, '' ) );
					start = best;
					continue;
				}

				// 没有合适断点，按视觉宽度硬切.
				var chunk = '';
				for ( var c = start; c < text.length; c++ ) {
					var test = chunk + text[ c ];
					if ( ctx.measureText( test ).width > maxW && chunk !== '' ) {
						break;
					}
					chunk = test;
				}
				lines.push( chunk );
				start += chunk.length;
			} else {
				// 最后一行：截断并加省略号.
				var last = remaining;
				while ( ctx.measureText( last + '…' ).width > maxW && last.length > 1 ) {
					last = last.slice( 0, -1 );
				}
				lines.push( last + '…' );
				return lines;
			}
		}

		return lines;
	}

	/**
	 * 根据文本长度自适应封面图 fallback 字号.
	 * 优先单行显示，放不下再缩字号，最后才换行。
	 */
	function fitThumbFallback( el ) {
		var text = ( el.textContent || '' ).trim();
		if ( ! text ) {
			return;
		}

		var parent = el.closest( '.thumb' );
		if ( ! parent ) {
			return;
		}

		// 可用区域 = 容器宽高 - padding(左右32px, 上下24px).
		var maxW = parent.clientWidth - 32;
		var maxH = parent.clientHeight - 24;
		if ( maxW <= 0 || maxH <= 0 ) {
			return;
		}

		var minSize = 16;
		var maxSize = 54;
		var canvas = document.createElement( 'canvas' );
		var ctx = canvas.getContext( '2d' );

		// 阶段1：尝试单行显示，从最大字号逐步缩小.
		for ( var size = maxSize; size >= minSize; size -= 2 ) {
			ctx.font = '950 ' + size + 'px system-ui, sans-serif';
			if ( ctx.measureText( text ).width <= maxW ) {
				el.style.fontSize = size + 'px';
				el.style.webkitLineClamp = 'unset';
				return;
			}
		}

		// 阶段2：最小字号单行仍放不下，进入2行模式.
		for ( var size2 = maxSize; size2 >= minSize; size2 -= 2 ) {
			ctx.font = '950 ' + size2 + 'px system-ui, sans-serif';
			var lineH = size2 * 1.2;
			if ( lineH * 2 > maxH ) {
				continue;
			}
			var lines = wrapText( text, maxW, 2, ctx );
			var maxLineW = 0;
			for ( var k = 0; k < lines.length; k++ ) {
				var w = ctx.measureText( lines[ k ] ).width;
				if ( w > maxLineW ) {
					maxLineW = w;
				}
			}
			if ( lines.length <= 2 && maxLineW <= maxW ) {
				el.style.fontSize = size2 + 'px';
				el.style.webkitLineClamp = '2';
				return;
			}
		}

		// 阶段3：兜底，使用最小字号.
		el.style.fontSize = minSize + 'px';
		el.style.webkitLineClamp = '2';
	}

	function init() {
		var thumbs = document.querySelectorAll( '.post-card .thumb' );
		thumbs.forEach( updateThumb );

		var fallbacks = document.querySelectorAll( '.thumb-fallback' );
		fallbacks.forEach( fitThumbFallback );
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

/* ── Share buttons ── */
(function () {
	function closeWechatPopup() {
		var overlay = document.querySelector( '.share-overlay' );
		var tooltip = document.querySelector( '.share-tooltip' );
		if (overlay) { overlay.remove(); }
		if (tooltip) { tooltip.remove(); }
	}

	function showWechatPopup(url) {
		closeWechatPopup();

		var overlay = document.createElement( 'div' );
		overlay.className = 'share-overlay';

		var tooltip = document.createElement( 'div' );
		tooltip.className = 'share-tooltip';

		var canvas = document.createElement( 'canvas' );
		var title  = document.createElement( 'p' );
		title.textContent = '打开微信，扫描二维码分享';

		var hint = document.createElement( 'p' );
		hint.textContent = '点击空白处关闭';
		hint.style.fontSize = '12px';
		hint.style.color = 'var(--muted)';

		tooltip.appendChild( canvas );
		tooltip.appendChild( title );
		tooltip.appendChild( hint );

		document.body.appendChild( overlay );
		document.body.appendChild( tooltip );

		overlay.addEventListener( 'click', closeWechatPopup );
		tooltip.addEventListener( 'click', function (e) { e.stopPropagation(); } );

		if (typeof window.QRCode !== 'undefined') {
			window.QRCode.toCanvas( canvas, url, { width: 180, margin: 2 }, function (error) {
				if (error) {
					title.textContent = '二维码生成失败，请手动复制链接';
				}
			} );
		} else {
			var img = document.createElement( 'img' );
			img.src = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' + encodeURIComponent( url );
			img.width  = 180;
			img.height = 180;
			img.alt    = '微信分享二维码';
			tooltip.insertBefore( img, canvas );
			canvas.remove();
		}
	}

	document.addEventListener(
		'click',
		function (e) {
			var btn = e.target.closest( '.share-btn' );
			if ( ! btn) {
				return;
			}

			var type = btn.getAttribute( 'data-type' );
			var url  = btn.getAttribute( 'data-url' );

			if ('copy' === type) {
				e.preventDefault();
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText( url ).then(
						function () {
							btn.classList.add( 'copied' );
							var label = btn.querySelector( 'span:last-child' );
							if (label) {
								var orig = label.textContent;
								label.textContent = '已复制';
								setTimeout(
									function () {
										btn.classList.remove( 'copied' );
										label.textContent = orig;
									},
									2000
								);
							}
						}
					);
				}
			} else if ('wechat' === type) {
				e.preventDefault();
				showWechatPopup( url );
			}
		}
	);
})();
