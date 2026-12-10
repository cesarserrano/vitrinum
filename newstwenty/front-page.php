<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>vitrinum</title>
<?php wp_head(); ?>

<style>
*{box-sizing:border-box}
html,body{margin:0;padding:0;background:#080b0d;color:#f1f1ec}
body{font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono",monospace}
a{color:inherit;text-decoration:none}

.v-page{
  min-height:100vh;
  background:
    radial-gradient(circle at 72% 25%,rgba(126,231,183,.08),transparent 34%),
    linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px),
    #080b0d;
  background-size:auto,72px 72px,72px 72px,auto;
}

.v-header{
  max-width:1180px;
  margin:0 auto;
  padding:28px 24px;
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
  border-bottom:1px solid rgba(255,255,255,.08);
}

.v-logo{
  font-size:26px;
  letter-spacing:.32em;
  color:#f1f1ec;
}

.v-sub{
  margin-top:6px;
  font-size:12px;
  color:#777;
  letter-spacing:.04em;
}

.v-nav{
  display:flex;
  gap:28px;
  font-size:12px;
  color:#aaa;
}

.v-hero{
  max-width:1180px;
  margin:0 auto;
  padding:64px 16px 90px;
  display:grid;
  grid-template-columns:1fr 420px;
  gap:80px;
  align-items:center;
}

.v-label{
  color:#7ee7b7;
  font-size:12px;
  text-transform:uppercase;
  letter-spacing:.22em;
}

.v-title{
  margin:42px 0;
  font-size:clamp(42px,14vw,72px);
  line-height:1.02;
  font-weight:400;
  letter-spacing:-.08em;
  color:#6f7472;
}

.v-title span{
  color:#7ee7b7;
}

.v-text{
  max-width:700px;
  color:#a1a1aa;
  font-size:14px;
  line-height:1.85;
}

.v-orbit{
  width:420px;
  height:420px;
  border:1px solid rgba(255,255,255,.08);
  border-radius:50%;
  position:relative;
  opacity:.85;
}

.v-orbit:before,
.v-orbit:after{
  content:"";
  position:absolute;
  inset:64px;
  border:1px solid rgba(255,255,255,.07);
  border-radius:50%;
}

.v-orbit:after{inset:132px;border-color:rgba(126,231,183,.16)}

.v-center{
  position:absolute;
  inset:160px;
  border:0px solid rgba(255,255,255,.10);
  border-radius:50%;
  display:grid;
  place-items:center;
  background:transparent;
  overflow:hidden;
}

.v-center img{
  width:72%;
  height:72%;
  object-fit:contain;
  opacity:.99;
}

.v-strip{
  border-top:1px solid rgba(255,255,255,.08);
  border-bottom:1px solid rgba(255,255,255,.08);
  background:rgba(255,255,255,.015);
}

.v-strip-inner{
  max-width:1180px;
  margin:0 auto;
  padding:34px 24px;
  display:grid;
  grid-template-columns:220px 1fr;
  gap:70px;
}

.v-small{
  font-size:12px;
  color:#777;
  text-transform:uppercase;
  letter-spacing:.22em;
}

.v-strip p{
  margin:0;
  max-width:760px;
  color:#c7c7c7;
  font-size:18px;
  line-height:1.7;
}

.v-section{
  max-width:1180px;
  margin:0 auto;
  padding:90px 24px;
}

.v-section h2{
  margin:18px 0 44px;
  max-width:760px;
  font-size:30px;
  line-height:1.12;
  font-weight:400;
  letter-spacing:-.05em;
  color:#d7d7d2;
}

.v-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:22px;
}

.v-card{
  min-height:auto;
  padding:22px;
  border:1px solid rgba(255,255,255,.09);
  background:rgba(255,255,255,.025);
  border-radius:22px;
}

.v-card h3{
  margin:0 0 12px;
  font-size:25px;
  font-weight:400;
}

.v-card .tag{
  color:#777;
  font-size:13px;
  margin-bottom:42px;
}

.v-card p{
  color:#b6b6b0;
  line-height:1.75;
  font-size:15px;
}

.v-featured{
  margin:24px 0 34px;
  padding:26px;
  border:1px solid rgba(126,231,183,.18);
  background:rgba(126,231,183,.035);
  border-radius:22px;
}

.v-featured-label{
  color:#7ee7b7;
  font-size:11px;
  text-transform:uppercase;
  letter-spacing:.22em;
  margin-bottom:14px;
}

.v-featured-title{
  font-size:30px;
  line-height:1.15;
  font-weight:400;
  color:#f1f1ec;
}

.v-featured-text{
  margin-top:12px;
  max-width:720px;
  color:#999;
  font-size:14px;
  line-height:1.7;
}

.v-readings{
  display:grid;
  gap:0;
  border-top:1px solid rgba(255,255,255,.08);
}

.v-reading{
  padding:24px 0;
  border-bottom:1px solid rgba(255,255,255,.08);
  display:flex;
  justify-content:space-between;
  gap:24px;
}

.v-reading strong{
  font-size:21px;
  font-weight:400;
  color:#e8e8e3;
}

.v-reading span{
  color:#777;
  font-size:12px;
}

.v-footer{
  max-width:1180px;
  margin:0 auto;
  padding:46px 24px;
  border-top:1px solid rgba(255,255,255,.08);
  color:#777;
  display:flex;
  justify-content:space-between;
  gap:30px;
}

@media(max-width:820px){
  .v-nav{display:none}
  .v-header{padding:24px 18px}
  .v-logo{font-size:20px}
  .v-hero{display:block;padding:86px 18px 120px}
  .v-orbit{display:none}
  .v-title{font-size:58px}
  .v-text{font-size:15px}
  .v-strip-inner{display:block;padding:22px 18px}
  .v-strip p{margin-top:24px;font-size:16px}
  .v-section{padding:70px 18px}
  .v-section h2{font-size:36px}
  .v-grid{grid-template-columns:1fr}
  .v-reading{display:block}
  .v-reading span{display:block;margin-top:10px}
  .v-footer{display:block;padding:36px 18px}
}
</style>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<main class="v-page">

<header class="v-header">
  <a href="<?php echo esc_url(home_url('/')); ?>">
    <div class="v-logo">vitrinum</div>
    <div class="v-sub">dados e pensamento.</div>
  </a>

  <nav class="v-nav">
    <a href="#leituras">leituras</a>
    <a href="#projetos">projetos</a>
    <a href="#metodo">método</a>
  </nav>
</header>

<section class="v-hero">
  <div>
    <div class="v-label">dados. estatística. curiosidade.</div>

    <h1 class="v-title">
      análises sobre coisas importantes.<br>
      <span>e outras nem tanto.</span>
    </h1>

    <p class="v-text">
      vitrinum investiga perguntas com dados, estatística e método.
      <br>
      algumas mudam decisões. outras começam com uma colher.
    </p>
  </div>

  <div class="v-orbit">
<div class="v-center">
  <img src="https://vitrinum.com/wp-content/uploads/2026/10/vitrinum-mini-cinza.png" alt="vitrinum">
</div>
  </div>
</section>

<section id="metodo" class="v-strip">
  <div class="v-strip-inner">
    <div class="v-small">como pensamos</div>
    <p>
      Perguntas primeiro. Dados depois.
      O objetivo não é produzir certeza artificial, mas reduzir o espaço disponível
      para conclusões ruins.
    </p>
  </div>
</section>

<section id="leituras" class="v-section">
<div class="v-small">leituras</div>
<h2>Perguntas que viraram análise.</h2>

<a class="v-featured" href="<?php echo esc_url(home_url('/quando-uma-colher-vira-concha/')); ?>">
  <div class="v-featured-label">em destaque</div>
  <div class="v-featured-title">Quando uma colher vira concha?</div>
  <div class="v-featured-text">
    Uma pergunta perfeitamente dispensável. Um rigor estatístico completamente desproporcional.
  </div>
</a>

<div class="v-small" style="margin-top:42px;">leituras recentes</div>
  <div class="v-readings">
    <?php
    $q = new WP_Query([
      'posts_per_page' => 5,
      'post_status' => 'publish',
      'ignore_sticky_posts' => true
    ]);

    if ($q->have_posts()):
      while ($q->have_posts()): $q->the_post();
    ?>
      <a class="v-reading" href="<?php the_permalink(); ?>">
        <strong><?php the_title(); ?></strong>
        <span><?php echo get_the_date('d M Y'); ?></span>
      </a>
    <?php
      endwhile;
      wp_reset_postdata();
    else:
    ?>
      <div class="v-reading">
        <strong>Ainda não há leituras publicadas.</strong>
        <span>em breve</span>
      </div>
    <?php endif; ?>
  </div>
</section>

<section id="projetos" class="v-section">
  <div class="v-small">projetos</div>
  <h2>Às vezes uma pergunta vira sistema.</h2>

  <div class="v-grid">
    <a class="v-card" href="https://wisignal.com.br">
      <h3>wisignal</h3>
      <div class="tag">reputação mobile e sinais operacionais</div>
      <p>Observabilidade de reviews, notas públicas, sentimento e risco reputacional em aplicativos.</p>
    </a>

    <a class="v-card" href="https://mysterionplay.com.br">
      <h3>mysterionplay</h3>
      <div class="tag">enigmas e observação coletiva</div>
      <p>Arquivo de mistérios visuais, pistas temporais e padrões de investigação coletiva.</p>
    </a>

    <a class="v-card" href="https://vitrinedoator.com.br">
      <h3>vitrine do ator</h3>
      <div class="tag">arte, presença e repertório</div>
      <p>Um projeto dedicado a artistas, obras, trajetórias e memória cultural.</p>
    </a>
  </div>
</section>

<section class="v-section">
  <div class="v-small">método</div>
  <h2>Evidência antes de conclusão.</h2>

  <div class="v-grid">
    <div class="v-card">
      <h3>independente</h3>
      <p>análise sem obrigação de chegar a uma conclusão conveniente.</p>
    </div>

    <div class="v-card">
      <h3>∞</h3>
      <p>perguntas em aberto.</p>
    </div>

    <div class="v-card">
      <h3>rastreável</h3>
      <p>fontes e método sempre que a análise permitir.</p>
    </div>
  </div>
</section>

<footer class="v-footer">
  <div>
    <div class="v-logo">vitrinum</div>
    <div class="v-sub">dados e pensamento.</div>
  </div>

  <p>
    Não seguimos tendências. Seguimos os dados.
    O que é menos glamouroso, mas costuma dar menos vergonha depois.
  </p>
</footer>

</main>

<?php wp_footer(); ?>
</body>
</html>
