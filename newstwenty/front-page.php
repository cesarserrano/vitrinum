<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>


</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<main class="v-page">

<?php get_template_part( 'template-parts/vitrinum', 'header' ); ?>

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
      <div class="tag">enigmas visuais · imagens com IA</div>
      <p>Investigações interativas com pistas e imagens produzidas com apoio de inteligência artificial.</p>
    </a>

    <a class="v-card" href="https://vitrinedoator.com.br">
      <h3>vitrine do ator</h3>
      <div class="tag">arte, presença e repertório</div>
      <p>Perfis artísticos, agenda cultural e ferramentas editoriais com apoio de inteligência artificial.</p>
    </a>

    <a class="v-card" href="<?php echo esc_url(home_url('/labs/hqc/')); ?>">
      <h3>hqc</h3>
      <div class="tag">jogo de estratégia e sistemas</div>
      <p>Decisões, recursos compartilhados e consequências que se acumulam numa agência de poderes questionáveis.</p>
    </a>

    <a class="v-card" href="<?php echo esc_url(home_url('/labs/vagas/')); ?>">
      <h3>radar de vagas</h3>
      <div class="tag">currículo · busca de vagas · IA</div>
      <p>Experimento que cruza trajetória profissional e preferências com vagas abertas.</p>
    </a>

    <a class="v-card" href="<?php echo esc_url(home_url('/labs/mao-leve/')); ?>">
      <h3>mão leve</h3>
      <div class="tag">jogo de cartas para uma pessoa</div>
      <p>Um jogo de rouba-monte com partidas completas, rivais e regras próprias.</p>
    </a>

    <a class="v-card" href="<?php echo esc_url(home_url('/labs/#sonare')); ?>">
      <h3>sonare</h3>
      <div class="tag">visão computacional para varejo</div>
      <p>Protótipo de reconhecimento de produtos e leitura de informações em tempo real.</p>
    </a>
  </div>
  <p><a class="v-contact-link" href="<?php echo esc_url(home_url('/labs/')); ?>">Ver todos os projetos nos Labs <span aria-hidden="true">→</span></a></p>
</section>

<section id="contato" class="v-section v-contact">
  <div class="v-small">projetos sob medida</div>
  <div class="v-contact-intro">
    <div>
      <h2>Tem um processo, dado ou ideia que pode virar ferramenta?</h2>
      <p>Dados, software e IA devem resolver um problema concreto. Comece com uma conversa de escopo e escolha o próximo passo com clareza.</p>
    </div>
  </div>
  <div class="v-offer-grid">
    <article class="v-offer">
      <div class="v-small">sessão de mapeamento</div>
      <h3>R$ 490</h3>
      <p>90 minutos para mapear uma rotina da sua operação, avaliar se automação ou IA faz sentido e sair com próximos passos documentados.</p>
      <a class="v-contact-link" href="https://wisignal.com.br/?servico=sessao-ia#contato">Solicitar horário <span aria-hidden="true">→</span></a>
    </article>
    <article class="v-offer">
      <div class="v-small">dados de produto e operação</div>
      <h3>Diagnóstico WiSignal</h3>
      <p>Análise assistida de avaliações de aplicativos ou de uma exportação CSV autorizada, com relatório e revisão humana.</p>
      <a class="v-contact-link" href="https://wisignal.com.br/?servico=diagnostico-csv#contato">Solicitar proposta <span aria-hidden="true">→</span></a>
    </article>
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

<?php get_template_part( 'template-parts/vitrinum', 'footer' ); ?>

</main>

<?php wp_footer(); ?>
</body>
</html>
