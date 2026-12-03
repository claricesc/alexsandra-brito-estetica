<?php
$pageTitle = 'Início';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow">SEU MOMENTO DE CUIDADO</span>
            <h1>Beleza, equilíbrio e <em>bem-estar</em>.</h1>
            <p>Reserve um tempo para você. Conheça nossos cuidados estéticos e terapias de massagem em um só lugar.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="agendar.php">Agendar meu horário <span>→</span></a>
                <a class="text-link" href="servicos.php">Conhecer serviços</a>
            </div>
            <div class="hero-note"><span class="note-line"></span> Cuidado pensado para você</div>
        </div>
        <div class="hero-art" role="img" aria-label="Ambiente acolhedor de estética">
            <div class="art-orbit"></div>
            <div class="art-card">
                <span class="art-label">AB</span>
                <span class="art-caption">Seu momento<br>de autocuidado</span>
            </div>
            <span class="floating-leaf leaf-one">✧</span>
            <span class="floating-leaf leaf-two">✦</span>
        </div>
    </div>
</section>

<section class="section intro-section">
    <div class="container intro-grid">
        <div>
            <span class="eyebrow">ALEXANDRA BRITO · ESTÉTICA & MASSOTERAPIA</span>
            <h2>Um espaço para <em>cuidar de você.</em></h2>
        </div>
        <p>Nosso objetivo é proporcionar uma experiência de cuidado e bem-estar. Escolha o procedimento ideal e agende seu atendimento de forma simples e rápida.</p>
    </div>
</section>

<section class="section services-preview">
    <div class="container">
        <div class="section-heading">
            <div><span class="eyebrow">NOSSOS CUIDADOS</span><h2>Encontre seu momento</h2></div>
            <a class="text-link" href="servicos.php">Ver todos os serviços →</a>
        </div>
        <div class="feature-grid">
            <article class="feature-card"><span class="feature-number">01</span><div class="feature-icon">✧</div><h3>Estética facial</h3><p>Cuidados para valorizar a saúde e a beleza da pele.</p></article>
            <article class="feature-card"><span class="feature-number">02</span><div class="feature-icon">❋</div><h3>Massoterapia</h3><p>Momentos de relaxamento, equilíbrio e bem-estar.</p></article>
            <article class="feature-card"><span class="feature-number">03</span><div class="feature-icon">✿</div><h3>Cuidados corporais</h3><p>Procedimentos voltados ao cuidado e à autoestima.</p></article>
        </div>
    </div>
</section>

<section class="booking-banner">
    <div class="container booking-banner-inner">
        <div><span class="eyebrow">É HORA DE SE CUIDAR</span><h2>Seu próximo momento especial começa aqui.</h2></div>
        <a class="btn btn-light" href="agendar.php">Quero agendar <span>→</span></a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
