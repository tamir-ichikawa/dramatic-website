import { ContactForm } from "./contact-form";
import { MotionLayer } from "./motion-layer";

const Arrow = () => <span aria-hidden="true">↗</span>;
const editPlans = [
  ["通常動画", "15分以内", "¥20,000", "カット編集・テロップ・BGM追加"],
  ["ショート動画", "90秒以内", "¥4,000", "短尺向けの軽編集"],
];
const consultPlans = [
  ["通常動画", "月4本・15分以内", "¥150,000", "企画・撮影・編集込み"],
  ["ショート動画", "月8本・90秒以内", "¥50,000", "TikTok・YouTube Shorts対応"],
];

export default function Home() {
  return (
    <main>
      <MotionLayer />
      <header className="site-header">
        <a className="brand" href="#top" aria-label="dramatic ホーム"><span className="brand-mark">d.</span><span>dramatic</span></a>
        <nav aria-label="メインナビゲーション"><a className="menu-link" data-label="SERVICE" href="#services"><span className="menu-label">SERVICE</span></a><a className="menu-link" data-label="PRICE" href="#price"><span className="menu-label">PRICE</span></a><a className="menu-link" data-label="WORKS" href="#works"><span className="menu-label">WORKS</span></a><a className="menu-link" data-label="ABOUT" href="#about"><span className="menu-label">ABOUT</span></a></nav>
        <a className="contact-link menu-link" data-label="CONTACT" href="#contact"><span className="menu-label">CONTACT</span><span className="contact-arrow"><Arrow /></span></a>
      </header>

      <section className="hero" id="top">
        <img className="hero-media" src="/images/dramatic-hero.jpg" alt="" fetchPriority="high" />
        <div className="hero-kicker">SNS CONSULTING / VIDEO PRODUCTION</div>
        <h1><span>まだ見ぬ物語を、</span><span className="outline">画面の向こうへ。</span></h1>
        <div className="hero-bottom"><p>戦略と映像で、ブランドの価値を<br />静かに、強く届ける。</p><a className="circle-link" href="#statement" aria-label="次のセクションへ">↓</a></div>
        <div className="hero-orbit orbit-one" /><div className="hero-orbit orbit-two" />
        <span className="hero-index">NO.23 — 2026</span>
      </section>

      <section className="statement section-pad" id="statement">
        <p className="eyebrow reveal">OUR PHILOSOPHY</p>
        <div className="statement-grid reveal"><h2>伝えるだけで終わらない。<br />心を動かす<br />クリエイティブを。</h2><div className="statement-copy"><p>誰に、何を、どう届けるか。私たちは戦略から撮影、編集、運用までをひとつにつなぎ、ブランドに眠る物語を引き出します。</p><p>数字の先にいる人の心へ。派手さではなく、本質で選ばれるコミュニケーションをつくります。</p></div></div>
        <figure className="statement-visual reveal"><img src="/images/philosophy-film-editing-v2.jpg" alt="ライトテーブルで35mmフィルムを切り貼りする編集風景" loading="lazy" /><figcaption><span>STRATEGY × CRAFT</span><span>物語の設計から、最後の一秒まで。</span></figcaption></figure>
      </section>

      <section className="services section-pad" id="services">
        <div className="section-heading reveal"><p className="eyebrow light">OUR SERVICE</p><h2>ブランドの発信を、<br />一気通貫で支える。</h2></div>
        <div className="service-list">
          <article className="service-card reveal"><span>01</span><figure className="service-image"><img src="/images/service-sns.jpg" alt="スマートフォンと写真を使ったSNSコンテンツ企画" loading="lazy" /></figure><div><p className="service-en">SNS CONSULTING</p><h3>SNS運用代行・コンサル</h3><p>発信方針の設計からコンテンツ企画、投稿運用、分析・改善まで。継続的なコミュニケーションでアカウントを育てます。</p></div><i>↗</i></article>
          <article className="service-card reveal"><span>02</span><figure className="service-image"><img src="/images/service-video.jpg" alt="スタジオで映像を撮影するカメラマン" loading="lazy" /></figure><div><p className="service-en">VIDEO PRODUCTION</p><h3>動画制作・撮影編集</h3><p>YouTube、TikTok、企業紹介など目的に合わせた動画を制作。企画・撮影・編集を一貫して担当します。</p></div><i>↗</i></article>
        </div>
      </section>

      <section className="price section-pad" id="price">
        <div className="section-heading dark reveal"><p className="eyebrow">PRICE</p><h2>必要な分だけ、<br />わかりやすく。</h2><p>表示価格はすべて税別です。</p></div>
        <figure className="price-visual reveal"><img src="/images/price-film.jpg" alt="制作工程を表現したフィルムと光の構成" loading="lazy" /><figcaption>PLAN / SHOOT / EDIT / DELIVER</figcaption></figure>
        <PriceBlock no="01" title="動画編集のみ" sub="素材提供あり" rows={editPlans} />
        <PriceBlock no="02" title="フルコンサルプラン" sub="企画＋撮影＋編集" rows={consultPlans} />
        <div className="options reveal"><h3>OPTION</h3><div><span>修正（3回目以降）</span><b>¥1,000 / 回</b><small>2回まで無料</small></div><div><span>サムネイル制作</span><b>¥2,000</b><small>1点</small></div><div><span>追尾モザイク</span><b>¥1,000 / 箇所〜</b><small>尺・難易度で変動</small></div></div>
        <p className="price-note reveal">SNS運用代行・コンサルは内容に応じて個別にお見積りします。撮影交通費は別途。動画編集の納期は内容により応相談（通常動画は目安1週間）です。</p>
      </section>

      <section className="works section-pad" id="works">
        <div className="works-head reveal"><div><p className="eyebrow">SELECTED WORKS</p><h2>制作実績</h2></div><a href="/works">VIEW ALL <Arrow /></a></div>
        <a className="coming-soon reveal" href="/works"><img src="/images/works-set.jpg" alt="公開を待つ静かな撮影スタジオ" loading="lazy" /><span className="coming-no">001</span><div><p>CASE STUDIES</p><h3>COMING SOON</h3><span>現在、公開準備を進めています。</span></div><i>↗</i></a>
      </section>

      <section className="about section-pad" id="about">
        <div className="about-grid reveal"><div className="about-intro"><p className="eyebrow light">ABOUT US</p><h2>合同会社<br />dramatic</h2><figure><img src="/images/about-studio.jpg" alt="合同会社dramaticの創作空間をイメージしたスタジオ" loading="lazy" /></figure></div><dl><div><dt>会社名</dt><dd>合同会社dramatic</dd></div><div><dt>設立</dt><dd>2026年（予定）</dd></div><div><dt>代表</dt><dd>登記完了後に掲載予定</dd></div><div><dt>所在地</dt><dd>登記完了後に掲載予定</dd></div><div><dt>事業内容</dt><dd>SNS運用支援 / 動画企画・撮影・編集 / クリエイティブ制作</dd></div></dl></div>
      </section>

      <section className="contact section-pad" id="contact">
        <div className="contact-intro reveal"><p className="eyebrow">CONTACT</p><h2>そのアイデアを、<br />物語にしよう。</h2><p>ご相談・お見積りは無料です。<br />まだ形になっていない段階でも、お気軽にご連絡ください。</p><figure><img src="/images/contact-light.jpg" alt="対話の始まりを表現する光と手" loading="lazy" /></figure></div><ContactForm />
      </section>

      <footer><a className="brand footer-brand" href="#top"><span className="brand-mark">d.</span><span>dramatic</span></a><div><a href="#services">SERVICE</a><a href="#price">PRICE</a><a href="#works">WORKS</a><a href="#about">ABOUT</a></div><small>© 2026 dramatic LLC.</small></footer>
    </main>
  );
}

function PriceBlock({ no, title, sub, rows }: { no: string; title: string; sub: string; rows: string[][] }) {
  return <div className="price-block reveal"><div className="price-title"><span>{no}</span><h3>{title}</h3><p>{sub}</p></div>{rows.map((p) => <div className="price-row" key={p[0]}><div><strong>{p[0]}</strong><small>{p[1]}</small></div><b>{p[2]}</b><p>{p[3]}</p></div>)}</div>;
}
