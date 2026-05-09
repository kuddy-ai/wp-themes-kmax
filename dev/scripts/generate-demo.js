/**
 * Demo 文件自动生成脚本（curl 版本）
 *
 * 使用 curl 从 WordPress 实际输出生成 Demo 文件，确保 Demo 与 WordPress 实现完全一致
 *
 * 使用方式：
 *   pnpm run demo:generate
 *
 * 前置条件：
 *   WordPress 开发环境必须运行 (docker compose -f dev/docker-compose.yml up -d)
 */

const { execSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const WP_BASE = 'http://127.0.0.1:8088';
const DOCS_DIR = path.join(__dirname, '../../docs');
const SRC_DIR = path.join(__dirname, '../../src');

// 页面配置
const PAGES = [
  { url: '/', output: 'index.html', name: '首页' },
  { url: '/?p=1', output: 'post.html', name: '文章详情' },
  { url: '/?cat=1', output: 'archive.html', name: '归档页' },
];

// Demo 专用元素
const DEMO_ELEMENTS = `
<style>
.theme-toggle {
  position: fixed;
  top: 12px;
  right: 12px;
  z-index: 1000;
  display: flex;
  gap: 8px;
  background: rgba(6, 17, 29, 0.9);
  padding: 8px 12px;
  border-radius: 8px;
  border: 1px solid var(--line);
}
.theme-toggle button {
  padding: 6px 12px;
  border-radius: 4px;
  font-size: 13px;
  cursor: pointer;
  background: transparent;
  border: 1px solid var(--line);
  color: var(--text);
  transition: all 0.2s;
}
.theme-toggle button.active {
  background: var(--green);
  border-color: var(--green);
  color: var(--bg);
}
.theme-toggle button:hover:not(.active) {
  border-color: var(--cyan);
}
.demo-badge {
  position: fixed;
  bottom: 12px;
  left: 12px;
  z-index: 1000;
  font-size: 12px;
  color: var(--muted);
  background: rgba(6, 17, 29, 0.9);
  padding: 8px 12px;
  border-radius: 8px;
  border: 1px solid var(--line);
}
.demo-badge a {
  color: var(--cyan);
  text-decoration: none;
}
.demo-badge a:hover {
  color: var(--green);
}
</style>
<div class="theme-toggle">
  <button class="btn-green active" onclick="setTheme('green')">极客绿</button>
  <button class="btn-purple" onclick="setTheme('purple')">霓虹紫</button>
</div>
<div class="demo-badge">
  这是静态 Demo | <a href="https://github.com/kuddy-ai/wp-themes-kmax">查看源码</a>
</div>
<script>
(function() {
  function setTheme(theme) {
    const root = document.documentElement;
    const buttons = document.querySelectorAll('.theme-toggle button');
    buttons.forEach(btn => btn.classList.remove('active'));
    if (theme === 'purple') {
      root.classList.add('theme-purple');
      buttons[1].classList.add('active');
    } else {
      root.classList.remove('theme-purple');
      buttons[0].classList.add('active');
    }
    localStorage.setItem('kmax-theme', theme);
  }
  window.setTheme = setTheme;
  const savedTheme = localStorage.getItem('kmax-theme');
  if (savedTheme) setTheme(savedTheme);
})();
</script>
`;

/**
 * 使用 curl 获取页面内容
 */
function fetchPage(url) {
  try {
    const result = execSync(`curl -s -L "${url}"`, {
      encoding: 'utf8',
      timeout: 10000,
    });
    return result;
  } catch (error) {
    console.error(`获取页面失败: ${url}`);
    return null;
  }
}

/**
 * 移除 WordPress 内联样式
 */
function removeWpInlineStyles(html) {
  // 移除所有 WordPress 内联样式（id 包含 -inline-css，使用单引号或双引号）
  html = html.replace(/<style id=["'][^"']*inline-css["'][^>]*>.*?<\/style>/gis, '');

  // 移除 WordPress 样式 link 标签（使用单引号或双引号）
  html = html.replace(/<link rel=["']stylesheet["'] id=["']wp-[^"']+["'][^>]*>/gi, '');

  // 移除 kmax-style 外部链接（我们将使用本地 style.css）
  html = html.replace(/<link rel=["']stylesheet["'] id=["']kmax-style-css["'][^>]*>/gi, '');

  return html;
}

/**
 * 转换链接为相对链接
 */
function convertLinks(html) {
  // 首页链接 (精确匹配站点根路径，支持 127.0.0.1 和 localhost)
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/?"/g, 'href="index.html"');

  // 文章链接 - archives/slug.html 格式（包含 URL encoded 中文）
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/archives\/[^"]+\.html[^"]*"/g, 'href="post.html"');

  // 文章链接 - 日期格式
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/\d{4}\/\d{2}\/\d{2}\/[^"]+"/g, 'href="post.html"');

  // 分类链接 - archives/category/slug 格式
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/archives\/category\/[^"]+"/g, 'href="archive.html"');

  // 分类链接 - category/slug 格式
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/category\/[^"]+"/g, 'href="archive.html"');

  // 标签链接 - archives/tag/slug 格式
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/archives\/tag\/[^"]+"/g, 'href="archive.html"');

  // 标签链接 - tag/slug 格式
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/tag\/[^"]+"/g, 'href="archive.html"');

  // 作者链接 - archives/author/slug 格式
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/archives\/author\/[^"]+"/g, 'href="index.html"');

  // 作者链接 - author/slug 格式
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/author\/[^"]+"/g, 'href="index.html"');

  // 归档链接
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/(archives|articles|categories|tags)\/?"/g, 'href="archive.html"');

  // 分页链接
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/page\/\d+[^"]*"/g, 'href="index.html"');

  // 搜索链接
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/\?s=[^"]+"/g, 'href="index.html"');

  // Feed 链接（RSS 不适用于静态页面）
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/feed[^"]*"/g, '');
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/comments\/feed[^"]*"/g, '');
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/[^"]*\/feed[^"]*"/g, '');

  // 移除 RSS link 标签
  html = html.replace(/<link rel=["']alternate["'] type=["']application\/rss\+xml["'][^>]*>/gi, '');

  // 移除 EditURI (xmlrpc.php)
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/xmlrpc\.php[^"]*"/g, '');
  html = html.replace(/<link rel=["']EditURI["'][^>]*>/gi, '');

  // 移除 canonical 链接
  html = html.replace(/<link rel=["']canonical["'][^>]*>/gi, '');

  // 移除评论 replytocom 链接
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/[^"]*\?replytocom=\d+[^"]*"/g, 'href="post.html#comments"');

  // 移除 wp-content/uploads 图片链接
  html = html.replace(/src="http:\/\/(127\.0\.0\.1|localhost):8088\/wp-content\/uploads\/[^"]+"/g, 'src="assets/logo.png"');
  html = html.replace(/srcset="[^"]*wp-content\/uploads[^"]*"/g, '');

  // 转换主题资源 URL (logo.png 等)
  html = html.replace(/src="http:\/\/(127\.0\.0\.1|localhost):8088\/wp-content\/themes\/kmax\/assets\/logo\.png[^"]*"/g, 'src="assets/logo.png"');

  // 转换 kmax.js 脚本链接
  html = html.replace(/src="http:\/\/(127\.0\.0\.1|localhost):8088\/wp-content\/themes\/kmax\/assets\/js\/kmax\.js[^"]*"/g, 'src="assets/js/kmax.js"');

  // 移除 REST API 和 admin 相关链接
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/wp-json[^"]+"/g, '');
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/wp-admin[^"]+"/g, '');
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/wp-login[^"]+"/g, '');

  // 移除 oembed 链接
  html = html.replace(/<link rel=["']alternate["'] title=["']oEmbed[^>]*>/gi, '');

  // 移除 shortlink
  html = html.replace(/<link rel=["']shortlink["'][^>]*>/gi, '');

  // 移除 emoji JSON URL（替换为空字符串）
  html = html.replace(/"concatemoji":"http:\/\/(127\.0\.0\.1|localhost):8088[^"]*"/g, '"concatemoji":""');

  // 移除 sourceURL 注释
  html = html.replace(/\/\/# sourceURL=http:\/\/(127\.0\.0\.1|localhost):8088[^\n]*\n/g, '');

  // 移除 rel='shortlink' href 属性
  html = html.replace(/href='http:\/\/(127\.0\.0\.1|localhost):8088\/\?p=[^']+'/g, '');

  // 移除随机文章链接
  html = html.replace(/href="http:\/\/(127\.0\.0\.1|localhost):8088\/\?kmax_random[^"]+"/g, 'href="post.html"');

  // 移除 action 属性
  html = html.replace(/action="http:\/\/(127\.0\.0\.1|localhost):8088[^"]+"/g, 'action="#"');

  return html;
}

/**
 * 确保 style.css 链接正确
 */
function ensureStyleLink(html) {
  // 移除 WordPress 注册的主题样式链接
  html = html.replace(/<link rel="stylesheet" id="kmax-style-css"[^>]*>/gi, '');

  // 添加 favicon link
  if (!html.includes('favicon.ico')) {
    html = html.replace('</head>', '<link rel="icon" href="favicon.ico">\n</head>');
  }

  // 检查是否已有 style.css 链接
  if (!html.includes('href="style.css"')) {
    html = html.replace('</head>', '<link rel="stylesheet" href="style.css">\n</head>');
  }

  return html;
}

/**
 * 注入 Demo 元素
 */
function injectDemoElements(html) {
  // 移除 WordPress admin bar
  html = html.replace(/<div id="wpadminbar"[^>]*>.*?<\/div>/gis, '');

  // 在 </body> 前注入 Demo 元素
  return html.replace('</body>', `${DEMO_ELEMENTS}\n</body>`);
}

/**
 * 处理 HTML 内容
 */
function processHtml(html) {
  html = removeWpInlineStyles(html);
  html = convertLinks(html);
  html = ensureStyleLink(html);
  html = injectDemoElements(html);
  html = html.replace(/\n{3,}/g, '\n\n');
  return html;
}

/**
 * 同步 style.css
 */
function syncStyleCss() {
  const srcStyle = path.join(SRC_DIR, 'style.css');
  const docsStyle = path.join(DOCS_DIR, 'style.css');

  if (fs.existsSync(srcStyle)) {
    fs.copyFileSync(srcStyle, docsStyle);
    console.log('✓ 已同步 style.css');
  }
}

/**
 * 生成 favicon.ico
 */
function generateFavicon() {
  const srcLogo = path.join(SRC_DIR, 'assets/logo.png');
  const docsFavicon = path.join(DOCS_DIR, 'favicon.ico');

  if (fs.existsSync(srcLogo)) {
    // 使用 ImageMagick 将 logo.png 转换为 favicon.ico
    try {
      execSync(`convert "${srcLogo}" -resize 32x32 "${docsFavicon}"`, { encoding: 'utf8' });
      console.log('✓ 已生成 favicon.ico');
    } catch (error) {
      console.warn('⚠ 无法生成 favicon.ico (ImageMagick 未安装)');
    }
  }
}

/**
 * 同步 assets 目录（递归复制）
 */
function syncAssets() {
  const srcAssets = path.join(SRC_DIR, 'assets');
  const docsAssets = path.join(DOCS_DIR, 'assets');

  if (fs.existsSync(srcAssets)) {
    // 递归复制 assets 目录
    function copyDir(src, dest) {
      if (!fs.existsSync(dest)) {
        fs.mkdirSync(dest, { recursive: true });
      }
      const entries = fs.readdirSync(src, { withFileTypes: true });
      for (const entry of entries) {
        const srcPath = path.join(src, entry.name);
        const destPath = path.join(dest, entry.name);
        if (entry.isDirectory()) {
          copyDir(srcPath, destPath);
        } else {
          fs.copyFileSync(srcPath, destPath);
        }
      }
    }
    copyDir(srcAssets, docsAssets);
    console.log('✓ 已同步 assets 目录');
  }
}

/**
 * 主函数
 */
function generateDemo() {
  console.log('🚀 开始生成 Demo 文件...\n');

  // 确保 docs 目录存在
  if (!fs.existsSync(DOCS_DIR)) {
    fs.mkdirSync(DOCS_DIR, { recursive: true });
  }

  // 同步静态资源
  syncStyleCss();
  syncAssets();
  generateFavicon();

  for (const pageConfig of PAGES) {
    console.log(`📄 正在获取: ${pageConfig.name} (${pageConfig.url})`);

    const url = `${WP_BASE}${pageConfig.url}`;
    const html = fetchPage(url);

    if (!html) {
      console.log(`   ✗ 获取失败`);
      continue;
    }

    // 处理 HTML
    const processedHtml = processHtml(html);

    // 保存文件
    const outputPath = path.join(DOCS_DIR, pageConfig.output);
    fs.writeFileSync(outputPath, processedHtml, 'utf8');
    console.log(`   ✓ 已保存: ${outputPath}`);
  }

  console.log('\n✅ Demo 文件生成完成！');
  console.log(`   输出目录: ${DOCS_DIR}`);
}

// 运行
generateDemo();