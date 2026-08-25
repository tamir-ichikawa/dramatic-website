import { mkdir, rm, writeFile, copyFile, readdir, cp } from "node:fs/promises";
import { join } from "node:path";

const origin = process.env.STATIC_SOURCE_ORIGIN || "http://localhost:3010";
const pagesRoot = "docs";
const publicUrl = "https://tamir-ichikawa.github.io/dramatic-website";

await rm(pagesRoot, { recursive: true, force: true });
await mkdir(join(pagesRoot, "assets"), { recursive: true });
await mkdir(join(pagesRoot, "works"), { recursive: true });
await mkdir(join(pagesRoot, "images"), { recursive: true });

const cssFiles = await readdir("dist/client/_next/static/css");
const cssFile = cssFiles.find((name) => name.endsWith(".css"));
if (!cssFile) throw new Error("Built stylesheet was not found.");
await copyFile(join("dist/client/_next/static/css", cssFile), join(pagesRoot, "assets/site.css"));
await copyFile("public/favicon.svg", join(pagesRoot, "favicon.svg"));
await copyFile("public/og.png", join(pagesRoot, "og.png"));
await cp("public/images", join(pagesRoot, "images"), { recursive: true });

const staticScript = `<script>
document.querySelectorAll('.reveal').forEach((element) => {
  const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
    if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); }
  }), { threshold: .12 });
  observer.observe(element);
});
const form = document.querySelector('.contact-form');
if (form) form.addEventListener('submit', (event) => {
  event.preventDefault();
  form.innerHTML = '<div class="form-success is-visible" role="status"><span>THANK YOU</span><h3>お問い合わせを受け付けました。</h3><p>こちらはサンプル表示です。WordPress化の際に送信先や自動返信を設定できます。</p></div>';
});
</script>`;

async function buildPage(route, output, depth) {
  const response = await fetch(`${origin}${route}`);
  if (!response.ok) throw new Error(`${route} returned ${response.status}`);
  let html = await response.text();
  html = html
    .replace(/<script\b[^>]*>[\s\S]*?<\/script>/gi, "")
    .replace(/<link\b[^>]*modulepreload[^>]*>/gi, "")
    .replace(/<link rel="stylesheet"[^>]*>/i, `<link rel="stylesheet" href="${depth}assets/site.css">`)
    .replaceAll("http://localhost:3000/og.png", `${publicUrl}/og.png`)
    .replaceAll('href="/favicon.svg"', `href="${depth}favicon.svg"`)
    .replaceAll('src="/images/', `src="${depth}images/`)
    .replaceAll('href="/works"', `href="${depth}works/"`)
    .replaceAll('href="/#', `href="${depth}#`)
    .replaceAll('href="/"', `href="${depth}"`)
    .replace("</body>", `${staticScript}</body>`);
  await writeFile(output, html);
}

await buildPage("/", join(pagesRoot, "index.html"), "./");
await buildPage("/works", join(pagesRoot, "works/index.html"), "../");
await writeFile(join(pagesRoot, ".nojekyll"), "");
