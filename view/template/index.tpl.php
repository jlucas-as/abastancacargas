<?php
require_once VIEW . 'common/head.tpl.php';
require_once VIEW . 'common/navbar.tpl.php';
?>

<div class="main">
    <section id="pagina-inicial" class="pt-100 pb-50 hero-bg-shape <?= isMobile() ? 'mt-5' : '' ?>">
        <style>
            .hero-bg-shape:before {
                background-image: url('<?= img('hero-bg.png') ?>');
            }
        </style>
        <div class="container">
            <div class="row align-items-center justify-content-lg-between justify-content-md-center justify-content-sm-center">
                <div class="col-md-12 col-lg-6">
                    <div class="hero-slider-content text-white pb-5" <?php if (isMobile()) echo 'style="margin-top:-20px;"'; ?>>
                        <h1 class="text-white">Comprometimento e Pontualidade</h1>
                        <p class="lead">Transporte com quem entende do assunto: frete fracionado, exclusivo, armazenagem e mudanças.</p>
                        <div class="action-btns mt-3">
                            <a href="<?= LINK_WHATSAPP ?>" class="btn btn-brand-03 btn-rounded mr-3">Chame no WhatsApp <i class="fab fa-whatsapp pl-2"></i></a>
                            <?php if (isMobile()) echo '<br>'; ?>
                            <a href="<?= LINK_EMAIL ?>" target="_blank" class="btn btn-white btn-circle btn-icon"><i class="fas fa-paper-plane"></i> </a> <span class="pl-2">Mande um e-mail</span>
                        </div>
                    </div>
                </div>

                <?php if (!isMobile()) { ?>
                    <div class="col-md-7 col-sm-9 col-lg-5">
                        <div class="sign-up-form-wrap position-relative z-index shadow-lg rounded p-3 mt-5 w-100 gray-light-bg">
                            <div class="sign-up-form-header text-center mb-4">
                                <h4 class="mb-1">Faça uma cotação</h4>
                            </div>
                            <div class="message-box d-none">
                                <div class="alert alert-danger"></div>
                            </div>
                            <?= includes('components.form-quotation') ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <section id="sobre-nos" class="position-relative overflow-hidden feature-section ptb-100">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-md-12 col-lg-6">
                    <div class="feature-contents section-heading">
                        <h2>Conheça um pouco mais da <?= SITE_NAME ?></h2>
                        <p>Na Abastança Cargas, nos destacamos no mercado pela excelência em soluções logísticas e pelo comprometimento do nosso time altamente capacitado. Nosso diferencial está na combinação de alta performance operacional e atenção aos detalhes, garantindo serviços de qualidade superior e a redução de problemas em suas operações. Conte conosco para transformar suas necessidades logísticas em experiências positivas e eficientes. Confie no nosso compromisso de entregar não apenas cargas, mas também resultados que impulsionam o sucesso do seu negócio.</p>

                        <ul class="check-list-wrap list-two-col py-3">
                            <li>Suporte 24h</li>
                            <li>Atendimento especializado</li>
                            <li>Equipe treinada</li>
                            <li>Carga 100% assegurada</li>
                            <li>Entrega no prazo</li>
                            <li>Transparência no processo</li>
                        </ul>

                        <div class="action-btns mt-4">
                            <a href="#pagina-inicial" class="btn btn-brand-03 mr-3" <?= isMobile() ? 'style="padding: 8px 22.5px;"' : '' ?>>Solicitar cotação</a>
                            <a href="<?= LINK_WHATSAPP ?>" class="btn btn-outline-brand-03" <?= isMobile() ? 'style="padding: 8px 22.5px;"' : '' ?>>Chame no WhatsApp <i class="fab fa-whatsapp pl-2"></i></a>
                        </div>
                    </div>
                </div>
                <?php if (!isMobile()) { ?>
                    <div class="col-md-6 col-lg-6 img-sobre">
                        <img src="<?= img('sobre-nos.jpg') ?>" class="img-fluid" alt="Sobre a <?= SITE_NAME ?>">
                        <div class="item-icon video-promo-content zap">
                            <a href="https://www.instagram.com/abastancacargas" class="text-center video-play-icon m-auto"><span class="fab fa-instagram"></span> </a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Missão, Visão e Valores</h2>
                <p class="text-muted">Conheça os pilares que guiam a Abastança Cargas</p>
            </div>

            <div class="row g-4">

                <!-- Missão -->
                <div class="col-md-4">
                    <div class="p-4 h-100 shadow-sm bg-white rounded">
                        <h4 class="fw-bold text-danger mb-3">Missão</h4>
                        <p class="text-muted">
                            Oferecer serviços de transporte com segurança, agilidade e responsabilidade,
                            garantindo a satisfação dos clientes em cada entrega.
                        </p>
                    </div>
                </div>

                <!-- Visão -->
                <div class="col-md-4">
                    <div class="p-4 h-100 shadow-sm bg-white rounded">
                        <h4 class="fw-bold text-danger mb-3">Visão</h4>
                        <p class="text-muted">
                            Ser reconhecida como uma transportadora confiável e eficiente,
                            tornando-se referência na região pela qualidade e compromisso com prazos.
                        </p>
                    </div>
                </div>

                <!-- Valores -->
                <div class="col-md-4">
                    <div class="p-4 h-100 shadow-sm bg-white rounded">
                        <h4 class="fw-bold text-danger mb-3">Valores</h4>
                        <ul class="list-unstyled text-muted mb-0">
                            <li>• Compromisso com o cliente</li>
                            <li>• Pontualidade</li>
                            <li>• Segurança nas entregas</li>
                            <li>• Transparência</li>
                            <li>• Responsabilidade</li>
                            <li>• Respeito</li>
                            <li>• Melhoria contínua</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="servicos" class="position-relative overflow-hidden ptb-100">
        <div class="mask-65" <?= isMobile() ? 'style="bottom:5%;"' : '' ?>></div>
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-md-9 col-lg-8">
                    <div class="section-heading text-center text-white">
                        <h2 class="text-white">Nossos serviços</h2>
                        <h3 class="text-white" style="font-size:1.7rem;">Transportamos sua carga para todo o Brasil</h3>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-sm-6 col-md-6 col-lg-4 col-6">
                    <div class="bg-white p-2 rounded text-center shadow mt-lg-0 mb-4">
                        <img class="w-100" src="<?= img('transporte-fracionado.png') ?>" />
                        <h5 class="mb-2 mt-2">Transporte fracionado</h5>
                        <p class="mb-2">Envie pequenas cargas pagando menos. Compartilhe espaço no caminhão e conte com uma logística rápida, segura e econômica para sua empresa.</p>
                        <a href="<?= LINK_WHATSAPP ?> sobre transporte fracionado" class="btn btn-brand-03 p-2"><span class="fab fa-whatsapp"></span> Saiba mais</a>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4 col-6">
                    <div class="bg-white p-2 rounded text-center shadow mt-lg-0 mb-4">
                        <img class="w-100" src="<?= img('transporte-exclusivo.png') ?>" />
                        <h5 class="mb-2 mt-2">Transporte exclusivo</h5>
                        <p class="mb-2">Sua carga viaja sozinha, com mais rapidez e segurança. O caminhão é dedicado à sua entrega, garantindo prazos mais curtos e controle total.</p>
                        <a href="<?= LINK_WHATSAPP ?> sobre transporte exclusivo" class="btn btn-brand-03 p-2"><span class="fab fa-whatsapp"></span> Saiba mais</a>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4 col-6">
                    <div class="bg-white p-2 rounded text-center shadow mt-lg-0 mb-4">
                        <img class="w-100" src="<?= img('transporte-de-mudancas.png') ?>" />
                        <h5 class="mb-2 mt-2">Transporte de mudanças</h5>
                        <p class="mb-2">Mudança residencial ou comercial com cuidado e segurança. Transportamos seus móveis e pertences com equipe preparada e total proteção.</p>
                        <a href="<?= LINK_WHATSAPP ?> sobre transporte de mudanças" class="btn btn-brand-03 p-2"><span class="fab fa-whatsapp"></span> Saiba mais</a>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4 col-6">
                    <div class="bg-white p-2 rounded text-center shadow mt-lg-0 mb-4">
                        <img class="w-100" src="<?= img('armazenagem-de-cargas.jpg') ?>" />
                        <h5 class="mb-2 mt-2">Armazenamento de cargas</h5>
                        <p class="mb-2">O serviço de armazenamento de cargas é a etapa inicial do transporte da sua carga. Armazenamos o sua carga para garantir que o mesma seja entrega nas melhores condições.</p>
                        <a href="<?= LINK_WHATSAPP ?> sobre armazenamento de cargas" class="btn btn-brand-03 p-2"><span class="fab fa-whatsapp"></span> Saiba mais</a>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4 col-6">
                    <div class="bg-white p-2 rounded text-center shadow mt-lg-0 mb-4">
                        <img class="w-100" src="<?= img('rastreamento-de-cargas.jpg') ?>" />
                        <h5 class="mb-2 mt-2">Rastreamento</h5>
                        <p class="mb-2">Acompanhe sua carga em tempo real com total visibilidade e controle durante todo o transporte. Garantimos mais segurança, previsibilidade e confiabilidade em cada etapa da entrega..</p>
                        <a href="<?= LINK_WHATSAPP ?> sobre rastreamento de cargas" class="btn btn-brand-03 p-2"><span class="fab fa-whatsapp"></span> Saiba mais</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="numeros" class="pt-5">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-md-9 col-lg-8">
                    <div class="section-heading text-center">
                        <h2 class="text-dark">Nossos números</h2>
                        <p class="text-dark">Transportamos sua carga para todo o Brasil, veja nossos números, isso é fruto de trabalho duro e comprometimento com nossos clientes e suas cargas.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 pb-2">
                    <div class="card">
                        <div class="card-body">
                            <div><span class="fas fa-map-marked-alt rounded-circle"></span></div>
                            <div>
                                <h3>+1530</h3>
                                <h4>Cidades atendidas</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pb-2">
                    <div class="card">
                        <div class="card-body">
                            <div><span class="fas fa-truck-loading rounded-circle"></span></div>
                            <div>
                                <h3>+159</h3>
                                <h4>Fretes todo mês</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pb-5">
                    <div class="card">
                        <div class="card-body">
                            <div><span class="fas fa-user-check rounded-circle"></span></div>
                            <div>
                                <h3>+353</h3>
                                <h4>Clientes satisfeitos</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php /*
    <section id="contato" class="contact-us-section pt-5 <?= isMobile() ? 'mb-2' : 'pb-5 mb-5' ?>">
        <div class="container">
            <div class="row justify-content-around">
                <div class="col-md-9 col-lg-8">
                    <div class="section-heading text-center mb-5">
                        <h2>Entre em contato</h2>
                        <p>Chame a qualquer momento, nos esforçamos para responder a todos o mais rápido possível.</p>
                    </div>
                </div>

                <div class="col-md-12 col-lg-5 mb-5 mb-md-5 mb-sm-5 mb-lg-0">
                    <div class="contact-us-form gray-light-bg rounded p-4">
                        <h4>Deseja falar com a gente?</h4>
                        <form action="<?= ROOT ?>email/enviar" method="POST" class="contact-us-form">
                            <input type="hidden" name="func" value="0" />
                            <input type="hidden" name="location" value="#contato" />

                            <div class="form-row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="name" placeholder="Digite seu nome" required="required">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <input type="email" class="form-control" name="email" placeholder="Digite seu e-mail" required="required">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <input type="tel" class="form-control" name="phone" placeholder="Digite seu telefone">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <textarea name="message" id="message" class="form-control" rows="7" cols="25" placeholder="Sua mensagem"></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-12 mt-3">
                                    <button type="submit" class="btn btn-brand-03 disabled" id="btnContactUs" style="pointer-events:all; cursor:pointer;">Enviar mensagem</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-12 col-lg-6">
                    <div class="contact-us-content">
                        <ul class="contact-info-list mb-0">
                            <li class="d-flex pb-2">
                                <div class="contact-icon mr-3">
                                    <span class="fas fa-location-arrow rounded-circle p-3"></span>
                                </div>
                                <div class="contact-text">
                                    <h5 class="mb-1">Nossa localização</h5>
                                    <p><a href="" target="_blank">R. Sd. Arlindo Sardanha, 36 - Parque Novo Mundo, São Paulo - SP, 02176-010</a></p>
                                </div>
                            </li>
                            <li class="d-flex pb-2">
                                <div class="contact-icon mr-3">
                                    <span class="fas fa-envelope rounded-circle p-3"></span>
                                </div>
                                <div class="contact-text">
                                    <h5 class="mb-1">E-mail</h5>
                                    <p class="mb-0"><a target="_blank" href="<?= LINK_EMAIL ?>"><?= EMAIL ?></a></p>
                                    <p class="mb-0"><a target="_blank" href="mailto:comercial2@abastancacargas.com.br">comercial2@abastancacargas.com.br</a></p>
                                    <p><a target="_blank" href="mailto:financeiro@abastancacargas.com.br">financeiro@abastancacargas.com.br</a></p>
                                </div>
                            </li>
                            <li class="d-flex">
                                <div class="contact-icon mr-3">
                                    <span class="fab fa-whatsapp rounded-circle p-3"></span>
                                </div>
                                <div class="contact-text">
                                    <h5 class="mb-1">Telefones</h5>
                                    <p>
                                        <a target="_blank" href="<?= LINK_WHATSAPP ?>"><i class="fab fa-whatsapp"></i> <?= WHATSAPP ?></a> |
                                        <a target="_blank" href="<?= LINK_WHATSAPP2 ?>"><i class="fab fa-whatsapp"></i> <?= WHATSAPP2 ?></a>
                                    </p>
                                </div>
                            </li>
                        </ul>
                        <hr class="mt-2 mb-3">
                        <iframe src="" width="100%" height="175" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    */ ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <section class="contact-section" id="contato">
        <div class="container">

            <!-- Cabeçalho -->
            <div class="contact-heading text-center">
                <span class="contact-subtitle">FALE CONOSCO</span>

                <h2>Como podemos ajudar sua empresa?</h2>

                <p>
                    Nossa equipe está pronta para oferecer as melhores
                    soluções em transporte de cargas.
                </p>
            </div>

            <div class="row">

                <!-- Formulário -->
                <div class="col-lg-7 d-flex mb-4">                        
                    <div class="contact-map w-100">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4530.30536108165!2d-46.573671999999995!3d-23.51296!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce5f71362d5e99%3A0x4d3f7b5c73a6783a!2sAbastan%C3%A7a%20Transporte%20de%20Cargas!5e1!3m2!1spt-BR!2sbr!4v1796155249473!5m2!1spt-BR!2sbr"
                            width="100%"
                            height="627"
                            style="border:0;"
                            loading="lazy"
                            title="Localização da Abastança Cargas"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>

                <!-- Informações de contato -->
                <div class="col-lg-5 d-flex mb-4">
                    <div class="contact-info-card w-100">

                        <h3>Canais de atendimento</h3>

                        <p class="contact-description">Fale diretamente com nossa equipe.</p>

                        <!-- WhatsApp -->
                        <div class="contact-item">

                            <div class="contact-icon">
                                <i class="bi bi-whatsapp"></i>
                            </div>

                            <div class="contact-details">
                                <h4>WhatsApp comercial</h4>
                                <a href="<?= LINK_WHATSAPP ?>" target="_blank" rel="noopener"><?= WHATSAPP ?></a>
                                <a href="<?= LINK_WHATSAPP2 ?>" target="_blank" rel="noopener"><?= WHATSAPP2 ?></a>
                            </div>
                        </div>

                        <!-- E-mails -->
                        <div class="contact-item">

                            <div class="contact-icon">
                                <i class="bi bi-envelope"></i>
                            </div>

                            <div class="contact-details">

                                <h4>Departamento comercial</h4>

                                <a href="<?= LINK_EMAIL ?>"><?= EMAIL ?></a>

                                <a href="mailto:comercial2@abastancacargas.com.br">
                                    comercial2@abastancacargas.com.br
                                </a>

                                <h4 class="mt-3">Departamento financeiro</h4>

                                <a href="mailto:financeiro@abastancacargas.com.br">
                                    financeiro@abastancacargas.com.br
                                </a>

                            </div>

                        </div>

                        <!-- Endereço -->
                        <div class="contact-item">

                            <div class="contact-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>

                            <div class="contact-details">

                                <h4>Nossa localização</h4>

                                <p>
                                    Rua Soldado Arlindo Sardanha, 36<br>
                                    Parque Novo Mundo, São Paulo - SP<br>
                                    CEP: 02176-010
                                </p>

                                <a class="contact-location-link" href="https://maps.app.goo.gl/YYgWT8EEr3XvvHcn6" target="_blank" rel="noopener">Como chegar<i class="bi bi-arrow-up-right"></i></a>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once VIEW . 'common/footer.tpl.php'; ?>