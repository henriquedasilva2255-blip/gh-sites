<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gabriel Henrique | Criação de Sites Profissionais - Piranguçu MG</title>
<meta name="description" content="Criação de sites profissionais para comércios locais. Sites rápidos, bonitos e que vendem no WhatsApp. Piranguçu MG e região.">
<link rel="canonical" href="https://gabrieldev.kesug.com/">
<meta name="robots" content="index, follow">
<meta name="author" content="Gabriel Henrique">

<!-- FAVICON - É ISSO QUE FAZ A LOGO APARECER NO GOOGLE -->
<link rel="icon" type="image/png" href="favicon.png">
<link rel="shortcut icon" type="image/png" href="favicon.png">
<link rel="apple-touch-icon" href="favicon.png">

<!-- OPEN GRAPH - PRA QUANDO MANDAR NO WHATSAPP APARECER A LOGO -->
<meta property="og:type" content="website">
<meta property="og:url" content="https://gabrieldev.kesug.com/">
<meta property="og:title" content="Gabriel Henrique | Criação de Sites Profissionais - Piranguçu MG">
<meta property="og:description" content="Sites rápidos, bonitos e que vendem no WhatsApp. Prévia grátis, sem enrolação.">
<meta property="og:image" content="https://gabrieldev.kesug.com/favicon.png">
<meta name="theme-color" content="#07090c">

<!-- DADOS ESTRUTURADOS - GOOGLE ENTENDE QUE VOCÊ É NEGÓCIO LOCAL -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "Gabriel Henrique - Criação de Sites",
  "url": "https://gabrieldev.kesug.com/",
  "image": "https://gabrieldev.kesug.com/favicon.png",
  "telephone": "+5535999004371",
  "address": { "@type": "PostalAddress", "addressLocality": "Piranguçu", "addressRegion": "MG", "addressCountry": "BR" },
  "priceRange": "R$297 - R$697",
  "description": "Criação de sites profissionais para comércios locais em Piranguçu MG."
}
</script>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
<style>
  *{font-family:'Inter',sans-serif}
  .font-display{font-family:'Sora',sans-serif}
  body{background:#07090c;color:#fff;overflow-x:hidden}
  .grad{background:linear-gradient(135deg,#2563eb,#06b6d4,#22c55e);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
  .btn-primary{background:linear-gradient(135deg,#2563eb,#06b6d4);box-shadow:0 10px 30px rgba(37,99,235,.4);transition:.3s}
  .btn-primary:hover{transform:translateY(-3px);box-shadow:0 18px 40px rgba(37,99,235,.6)}
  .card{transition:.4s}
  .card:hover{transform:translateY(-8px);border-color:#2563eb!important}
  .card img{transition:.6s}
  .card:hover img{transform:scale(1.08)}
  .glass{background:rgba(255,255,255,.06);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,.1)}
  .reveal{opacity:0;transform:translateY(40px)}
  .marquee{animation:marquee 22s linear infinite}
  @keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}
  .float{animation:float 3s ease-in-out infinite}
  @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
  .counter{font-variant-numeric:tabular-nums}
  ::-webkit-scrollbar{width:8px}::-webkit-scrollbar-thumb{background:#2563eb;border-radius:99px}
  .filter-active{background:#fff!important;color:#000!important}
</style>
</head>
<body>

<!-- BARRA TOPO -->
<div class="bg-white text-black text-center py-2 text-[12px] md:text-sm font-bold overflow-hidden">
  <div class="flex whitespace-nowrap marquee gap-10 w-max">
    <span>SITES PROFISSIONAIS PARA LOJAS LOCAIS &nbsp;•&nbsp; ENTREGA RÁPIDA &nbsp;•&nbsp; FOCO EM VENDAS NO WHATSAPP &nbsp;•&nbsp; PIRANGUÇU - MG &nbsp;•&nbsp;</span>
    <span>SITES PROFISSIONAIS PARA LOJAS LOCAIS &nbsp;•&nbsp; ENTREGA RÁPIDA &nbsp;•&nbsp; FOCO EM VENDAS NO WHATSAPP &nbsp;•&nbsp; PIRANGUÇU - MG &nbsp;•&nbsp;</span>
  </div>
</div>

<!-- HEADER COM LOGO REAL -->
<header class="max-w-7xl mx-auto flex items-center justify-between px-4 py-4 sticky top-0 z-50 bg-[#07090c]/90 backdrop-blur-md">
  <a href="#" class="flex items-center gap-3">
    <!-- AQUI AGORA USA SEU favicon.png -->
    <img src="favicon.png" alt="Logo Gabriel Henrique" class="w-11 h-11 rounded-xl object-cover shadow-lg border border-white/10" onerror="this.style.display='none';document.getElementById('logo-fallback').style.display='flex'">
    <div id="logo-fallback" class="w-11 h-11 bg-gradient-to-br from-blue-600 to-cyan-400 rounded-xl hidden items-center justify-center text-white font-black text-xl font-display">G</div>
    <div class="leading-none"><p class="font-display font-extrabold text-xl tracking-tight">GABRIEL <span class="grad">HENRIQUE</span></p><p class="text-[10px] tracking-[.3em] text-zinc-400">WEB DESIGNER • PIRANGUÇU MG</p></div>
  </a>
  <nav class="hidden md:flex gap-7 text-sm font-semibold text-zinc-300">
    <a href="#projetos" class="hover:text-white">Projetos</a>
    <a href="#servicos" class="hover:text-white">Serviços</a>
    <a href="#sobre" class="hover:text-white">Sobre Mim</a>
    <a href="#processo" class="hover:text-white">Como Funciona</a>
    <a href="#depoimentos" class="hover:text-white">Depoimentos</a>
    <a href="#contato" class="hover:text-white">Contato</a>
  </nav>
  <a href="https://wa.me/5535999004371?text=Ol%C3%A1%20Gabriel!%20Quero%20um%20site%20para%20minha%20loja" target="_blank" class="btn-primary px-5 py-2.5 rounded-full font-bold text-sm flex items-center gap-2"><i data-lucide="message-circle" class="w-4 h-4"></i> Orçamento Grátis</a>
</header>

<!-- HERO -->
<section class="max-w-7xl mx-auto px-4 pt-8 md:pt-14 grid lg:grid-cols-2 gap-10 items-center">
  <div>
    <span class="hero-el glass px-3 py-1.5 rounded-full text-xs font-bold inline-flex items-center gap-2"><span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span> AGENDA ABERTA PARA NOVOS PROJETOS</span>
    <h1 class="hero-el font-display font-extrabold text-[52px] md:text-[76px] leading-[0.95] mt-5">SITES QUE FAZEM<br><span class="grad">SUA LOJA VENDER</span><br>MAIS.</h1>
    <p class="hero-el text-zinc-400 mt-5 text-base md:text-lg leading-relaxed max-w-[560px]">Eu crio sites rápidos, bonitos e focados em trazer clientes pelo WhatsApp e Google. Sem enrolação, sem mensalidade escondida. Seu negócio com cara de empresa grande, com preço de quem é daqui.</p>
    <div class="hero-el flex flex-wrap gap-3 mt-7">
      <a href="https://wa.me/5535999004371?text=Quero%20um%20or%C3%A7amento%20de%20site" target="_blank" class="btn-primary px-6 py-3.5 rounded-full font-extrabold flex items-center gap-2">Quero Meu Site <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
      <a href="#projetos" class="bg-white text-black px-6 py-3.5 rounded-full font-extrabold">Ver Projetos</a>
    </div>
    <div class="hero-el flex gap-8 mt-9">
      <div><p class="font-display font-extrabold text-3xl counter" data-count="12">0</p><p class="text-xs text-zinc-400 mt-1">Projetos Entregues</p></div>
      <div><p class="font-display font-extrabold text-3xl counter" data-count="100">0</p><p class="text-xs text-zinc-400 mt-1">% Foco em Vendas</p></div>
      <div><p class="font-display font-extrabold text-3xl">24h</p><p class="text-xs text-zinc-400 mt-1">Resposta Média</p></div>
    </div>
  </div>
  <div class="hero-el relative">
    <div class="rounded-[28px] overflow-hidden border border-white/10 shadow-2xl">
      <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1000&q=80&auto=format&fit=crop" alt="Dashboard de site profissional" class="w-full h-[380px] md:h-[520px] object-cover">
    </div>
    <div class="float absolute -bottom-5 -left-2 md:-left-5 bg-white text-black rounded-2xl p-4 shadow-2xl flex items-center gap-3 max-w-[280px]">
      <div class="w-11 h-11 bg-green-500 rounded-full flex items-center justify-center text-white shrink-0"><i data-lucide="trending-up" class="w-5 h-5"></i></div>
      <div><p class="font-extrabold text-sm leading-tight">Mais clientes no WhatsApp</p><p class="text-xs text-zinc-500 mt-1">Sites otimizados para conversão</p></div>
    </div>
    <div class="float absolute top-4 -right-2 md:-right-4 bg-blue-600 text-white rounded-2xl px-4 py-3 shadow-2xl font-bold text-sm" style="animation-delay:1s">SITE PRONTO<br>EM POUCOS DIAS</div>
  </div>
</section>

<!-- LOGOS / SEGMENTOS -->
<section class="max-w-7xl mx-auto px-4 mt-16">
  <div class="glass rounded-[24px] p-5 grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
    <div class="flex items-center justify-center gap-2 font-bold text-sm text-zinc-300"><i data-lucide="store" class="w-5 h-5 text-blue-400"></i> Lojas de Roupa</div>
    <div class="flex items-center justify-center gap-2 font-bold text-sm text-zinc-300"><i data-lucide="utensils" class="w-5 h-5 text-blue-400"></i> Restaurantes</div>
    <div class="flex items-center justify-center gap-2 font-bold text-sm text-zinc-300"><i data-lucide="scissors" class="w-5 h-5 text-blue-400"></i> Salões de Beleza</div>
    <div class="flex items-center justify-center gap-2 font-bold text-sm text-zinc-300"><i data-lucide="wrench" class="w-5 h-5 text-blue-400"></i> Prestadores de Serviço</div>
  </div>
</section>

<!-- SOBRE MIM - NOVA SEÇÃO PRA CONFIANÇA -->
<section id="sobre" class="max-w-7xl mx-auto px-4 mt-16 md:mt-24">
  <div class="grid lg:grid-cols-2 gap-8 items-center bg-white/[.04] border border-white/10 rounded-[32px] p-6 md:p-10">
    <div class="flex items-center gap-5">
      <img src="favicon.png" alt="Gabriel Henrique" class="w-24 h-24 md:w-32 md:h-32 rounded-[24px] object-cover border border-white/20 shadow-2xl">
      <div>
        <p class="text-blue-400 font-bold text-sm tracking-widest">SOBRE MIM</p>
        <h2 class="font-display font-extrabold text-3xl md:text-4xl leading-tight mt-1">Prazer, eu sou o<br><span class="grad">Gabriel Henrique</span></h2>
        <p class="text-zinc-400 text-sm mt-2">Web Designer de Piranguçu - MG • (35) 99900-4371</p>
      </div>
    </div>
    <div>
      <p class="text-zinc-300 leading-relaxed">Sou de Piranguçu e ajudo comércios locais a venderem mais com sites profissionais. Eu mesmo atendo, eu mesmo crio, eu mesmo entrego. Sem agência no meio, sem enrolação, sem mensalidade escondida.</p>
      <div class="grid grid-cols-3 gap-3 mt-5 text-center">
        <div class="bg-black/30 rounded-2xl p-3"><p class="font-extrabold">✓ Prévia Grátis</p><p class="text-[11px] text-zinc-400 mt-1">Você vê antes de pagar</p></div>
        <div class="bg-black/30 rounded-2xl p-3"><p class="font-extrabold">✓ Atendimento Direto</p><p class="text-[11px] text-zinc-400 mt-1">Fala comigo no WhatsApp</p></div>
        <div class="bg-black/30 rounded-2xl p-3"><p class="font-extrabold">✓ Daqui da Região</p><p class="text-[11px] text-zinc-400 mt-1">Piranguçu e Sul de Minas</p></div>
      </div>
      <div class="flex flex-wrap gap-2 mt-5">
        <a href="https://instagram.com/gabriel4567henrique" target="_blank" class="bg-white/10 px-4 py-2 rounded-full text-sm font-bold flex items-center gap-2"><i data-lucide="instagram" class="w-4 h-4"></i> @gabriel4567henrique</a>
        <a href="https://wa.me/5535999004371" target="_blank" class="bg-green-600 px-4 py-2 rounded-full text-sm font-bold">Chamar no WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<!-- PROJETOS -->
<section id="projetos" class="max-w-7xl mx-auto px-4 mt-16 md:mt-24">
  <div class="flex flex-wrap justify-between items-end gap-4">
    <div>
      <p class="text-blue-400 font-bold text-sm tracking-widest">PORTFÓLIO</p>
      <h2 class="reveal font-display font-extrabold text-4xl md:text-6xl mt-2">PROJETOS <span class="grad">RECENTES</span></h2>
      <p class="reveal text-zinc-400 mt-2">Clique para ver o projeto completo.</p>
    </div>
    <div class="flex gap-2 flex-wrap">
      <button onclick="filtrar('all',this)" class="filtro filter-active bg-white/10 px-4 py-2 rounded-full font-bold text-sm">Todos</button>
      <button onclick="filtrar('loja',this)" class="filtro bg-white/10 px-4 py-2 rounded-full font-bold text-sm">Lojas</button>
      <button onclick="filtrar('servico',this)" class="filtro bg-white/10 px-4 py-2 rounded-full font-bold text-sm">Serviços</button>
      <button onclick="filtrar('landing',this)" class="filtro bg-white/10 px-4 py-2 rounded-full font-bold text-sm">Landing Page</button>
    </div>
  </div>
  <div id="grid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 mt-7"></div>
</section>

<!-- SERVIÇOS -->
<section id="servicos" class="max-w-7xl mx-auto px-4 mt-16 md:mt-24">
  <p class="text-blue-400 font-bold text-sm tracking-widest">O QUE EU FAÇO</p>
  <h2 class="reveal font-display font-extrabold text-4xl md:text-6xl mt-2">TUDO QUE SUA LOJA<br>PRECISA PARA VENDER</h2>
  <div class="grid md:grid-cols-3 gap-4 mt-7">
    <div class="reveal card bg-white/[.04] border border-white/10 rounded-[24px] p-6">
      <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center"><i data-lucide="monitor" class="w-6 h-6"></i></div>
      <h3 class="font-display font-bold text-xl mt-4">Site Institucional</h3>
      <p class="text-zinc-400 text-sm mt-2 leading-relaxed">Site completo da sua empresa, com história, serviços, fotos, localização e botão direto para o WhatsApp. Ideal para passar credibilidade.</p>
      <p class="font-extrabold mt-4 text-lg">A partir de R$ 497</p>
      <a href="https://wa.me/5535999004371?text=Quero%20um%20Site%20Institucional" target="_blank" class="inline-flex items-center gap-2 mt-3 font-bold text-blue-400">Quero esse <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="reveal card bg-white/[.04] border border-blue-500/40 rounded-[24px] p-6 relative">
      <span class="absolute -top-3 right-5 bg-blue-600 text-xs font-black px-3 py-1 rounded-full">MAIS PEDIDO</span>
      <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-cyan-400 rounded-xl flex items-center justify-center"><i data-lucide="zap" class="w-6 h-6"></i></div>
      <h3 class="font-display font-bold text-xl mt-4">Landing Page de Vendas</h3>
      <p class="text-zinc-400 text-sm mt-2 leading-relaxed">Página focada em um único objetivo: fazer o cliente chamar no WhatsApp. Perfeita para promoções, lançamentos e serviços.</p>
      <p class="font-extrabold mt-4 text-lg">A partir de R$ 297</p>
      <a href="https://wa.me/5535999004371?text=Quero%20uma%20Landing%20Page" target="_blank" class="inline-flex items-center gap-2 mt-3 font-bold text-blue-400">Quero essa <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="reveal card bg-white/[.04] border border-white/10 rounded-[24px] p-6">
      <div class="w-12 h-12 bg-cyan-500 rounded-xl flex items-center justify-center"><i data-lucide="shopping-bag" class="w-6 h-6"></i></div>
      <h3 class="font-display font-bold text-xl mt-4">Catálogo / Loja Virtual</h3>
      <p class="text-zinc-400 text-sm mt-2 leading-relaxed">Mostre seus produtos com foto, preço e botão de compra direto no WhatsApp. O cliente escolhe e já chama você para fechar.</p>
      <p class="font-extrabold mt-4 text-lg">A partir de R$ 697</p>
      <a href="https://wa.me/5535999004371?text=Quero%20um%20Cat%C3%A1logo%20Online" target="_blank" class="inline-flex items-center gap-2 mt-3 font-bold text-blue-400">Quero esse <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
  </div>
</section>

<!-- PROCESSO -->
<section id="processo" class="max-w-7xl mx-auto px-4 mt-16 md:mt-24">
  <div class="bg-white text-black rounded-[32px] p-6 md:p-10">
    <div class="grid lg:grid-cols-2 gap-8 items-center">
      <div>
        <p class="text-blue-600 font-bold text-sm tracking-widest">COMO FUNCIONA</p>
        <h2 class="font-display font-extrabold text-4xl md:text-5xl leading-tight mt-2">DO PEDIDO AO SITE<br>NO AR EM 4 PASSOS</h2>
        <p class="text-zinc-600 mt-3">Processo simples, sem burocracia. Você não precisa entender de tecnologia, eu cuido de tudo.</p>
        <a href="https://wa.me/5535999004371?text=Quero%20come%C3%A7ar%20meu%20site%20agora" target="_blank" class="bg-black text-white px-6 py-3 rounded-full font-bold inline-flex gap-2 mt-5 items-center">Começar Agora <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
      </div>
      <div class="space-y-3">
        <div class="flex gap-4 bg-zinc-100 rounded-2xl p-4"><span class="w-10 h-10 bg-black text-white rounded-full flex items-center justify-center font-black shrink-0">1</span><div><p class="font-extrabold">Você me chama no WhatsApp</p><p class="text-sm text-zinc-600">Conta o que sua loja faz e o que você quer vender mais.</p></div></div>
        <div class="flex gap-4 bg-zinc-100 rounded-2xl p-4"><span class="w-10 h-10 bg-black text-white rounded-full flex items-center justify-center font-black shrink-0">2</span><div><p class="font-extrabold">Eu crio uma prévia grátis</p><p class="text-sm text-zinc-600">Você vê como vai ficar antes de pagar qualquer coisa.</p></div></div>
        <div class="flex gap-4 bg-zinc-100 rounded-2xl p-4"><span class="w-10 h-10 bg-black text-white rounded-full flex items-center justify-center font-black shrink-0">3</span><div><p class="font-extrabold">Ajustamos juntos</p><p class="text-sm text-zinc-600">Mudamos cores, fotos, textos e preços até ficar do seu jeito.</p></div></div>
        <div class="flex gap-4 bg-zinc-100 rounded-2xl p-4"><span class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-black shrink-0">4</span><div><p class="font-extrabold">Site no ar e vendendo</p><p class="text-sm text-zinc-600">Publico seu site e te ensino a divulgar no Instagram e WhatsApp.</p></div></div>
      </div>
    </div>
  </div>
</section>

<!-- DEPOIMENTOS -->
<section id="depoimentos" class="max-w-7xl mx-auto px-4 mt-16 md:mt-24">
  <h2 class="reveal font-display font-extrabold text-4xl md:text-5xl text-center">QUEM CONTRATOU, <span class="grad">RECOMENDA</span></h2>
  <div class="grid md:grid-cols-3 gap-4 mt-7">
    <div class="reveal bg-white/[.04] border border-white/10 rounded-[24px] p-6"><div class="text-yellow-400 tracking-widest text-sm">★★★★★</div><p class="mt-3 text-zinc-300 leading-relaxed">"O site ficou muito mais bonito que eu imaginava. Comecei a receber cliente pelo Google na primeira semana."</p><div class="flex items-center gap-3 mt-5"><img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&q=80&auto=format&fit=crop" class="w-11 h-11 rounded-full object-cover" alt="Cliente"><div><p class="font-bold text-sm">Mariana Souza</p><p class="text-xs text-zinc-400">Loja de Roupas</p></div></div></div>
    <div class="reveal bg-white/[.04] border border-white/10 rounded-[24px] p-6"><div class="text-yellow-400 tracking-widest text-sm">★★★★★</div><p class="mt-3 text-zinc-300 leading-relaxed">"Atendimento rápido, preço justo e ele explicou tudo. Meu WhatsApp começou a tocar muito mais depois do site."</p><div class="flex items-center gap-3 mt-5"><img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&q=80&auto=format&fit=crop" class="w-11 h-11 rounded-full object-cover" alt="Cliente"><div><p class="font-bold text-sm">Carlos Oliveira</p><p class="text-xs text-zinc-400">Prestador de Serviços</p></div></div></div>
    <div class="reveal bg-white/[.04] border border-white/10 rounded-[24px] p-6"><div class="text-yellow-400 tracking-widest text-sm">★★★★★</div><p class="mt-3 text-zinc-300 leading-relaxed">"Eu não entendia nada de site e ele fez tudo. Agora minha loja aparece no Google e passa muito mais confiança."</p><div class="flex items-center gap-3 mt-5"><img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&q=80&auto=format&fit=crop" class="w-11 h-11 rounded-full object-cover" alt="Cliente"><div><p class="font-bold text-sm">Fernanda Lima</p><p class="text-xs text-zinc-400">Salão de Beleza</p></div></div></div>
  </div>
</section>

<!-- FAQ - AJUDA NO GOOGLE -->
<section class="max-w-7xl mx-auto px-4 mt-16 md:mt-24">
  <h2 class="font-display font-extrabold text-3xl md:text-4xl text-center">PERGUNTAS <span class="grad">FREQUENTES</span></h2>
  <div class="grid md:grid-cols-2 gap-4 mt-7">
    <div class="glass rounded-[20px] p-5"><p class="font-bold">Quanto custa um site em Piranguçu?</p><p class="text-zinc-400 text-sm mt-2">A partir de R$ 297 para Landing Page, R$ 497 para Site Institucional e R$ 697 para Catálogo. Você recebe prévia grátis antes de pagar.</p></div>
    <div class="glass rounded-[20px] p-5"><p class="font-bold">Em quanto tempo meu site fica pronto?</p><p class="text-zinc-400 text-sm mt-2">Em poucos dias. Landing Page em 2 a 4 dias, site completo em 5 a 7 dias, dependendo das fotos e textos.</p></div>
    <div class="glass rounded-[20px] p-5"><p class="font-bold">Preciso pagar mensalidade?</p><p class="text-zinc-400 text-sm mt-2">Não. Sem mensalidade escondida. Você paga pelo site e ele é seu. Se quiser manutenção depois, combinamos à parte.</p></div>
    <div class="glass rounded-[20px] p-5"><p class="font-bold">Você atende só Piranguçu?</p><p class="text-zinc-400 text-sm mt-2">Atendo Piranguçu, Itajubá, São Lourenço e todo o Sul de Minas. Tudo pelo WhatsApp, 100% online.</p></div>
  </div>
</section>

<!-- CTA FINAL / CONTATO -->
<section id="contato" class="max-w-7xl mx-auto px-4 mt-16 md:mt-24 mb-16">
  <div class="relative rounded-[32px] overflow-hidden border border-white/10">
    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=1400&q=80&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover" alt="Equipe trabalhando">
    <div class="absolute inset-0 bg-black/75"></div>
    <div class="relative p-8 md:p-14 grid lg:grid-cols-2 gap-8 items-center">
      <div>
        <h2 class="font-display font-extrabold text-4xl md:text-6xl leading-[0.95]">VAMOS COLOCAR<br><span class="grad">SUA LOJA NO AR?</span></h2>
        <p class="text-zinc-300 mt-4 max-w-[500px]">Me chama no WhatsApp agora e receba uma prévia gratuita do seu site. Sem compromisso, sem pressão. Você só decide depois de ver.</p>
        <div class="flex flex-wrap gap-3 mt-6">
          <a href="https://wa.me/5535999004371?text=Ol%C3%A1%20Gabriel!%20Quero%20a%20pr%C3%A9via%20gr%C3%A1tis%20do%20meu%20site" target="_blank" class="btn-primary px-6 py-3.5 rounded-full font-extrabold flex items-center gap-2"><i data-lucide="message-circle" class="w-5 h-5"></i> Pedir Prévia Grátis</a>
          <a href="tel:+5535999004371" class="bg-white text-black px-6 py-3.5 rounded-full font-extrabold flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4"></i> (35) 99900-4371</a>
        </div>
      </div>
      <div class="glass rounded-[24px] p-6">
        <p class="font-display font-bold text-xl">Peça seu orçamento em 1 minuto</p>
        <p class="text-sm text-zinc-400 mt-1">Preencha e eu te chamo no WhatsApp.</p>
        <form onsubmit="enviarWhats(event)" class="space-y-3 mt-5">
          <input id="nome" required placeholder="Seu nome" class="w-full bg-black/40 border border-white/20 rounded-xl px-4 py-3 outline-none focus:border-blue-500 placeholder:text-zinc-500">
          <input id="negocio" required placeholder="Qual o seu negócio? Ex: Loja de roupas" class="w-full bg-black/40 border border-white/20 rounded-xl px-4 py-3 outline-none focus:border-blue-500 placeholder:text-zinc-500">
          <select id="tipo" class="w-full bg-black/40 border border-white/20 rounded-xl px-4 py-3 outline-none focus:border-blue-500 text-white">
            <option>Site Institucional</option>
            <option>Landing Page de Vendas</option>
            <option>Catálogo / Loja Virtual</option>
            <option>Ainda não sei, me ajuda</option>
          </select>
          <button class="btn-primary w-full py-3.5 rounded-xl font-extrabold flex items-center justify-center gap-2"><i data-lucide="send" class="w-4 h-4"></i> Enviar e Receber Prévia</button>
        </form>
      </div>
    </div>
  </div>
  <p class="text-center text-zinc-500 text-xs mt-8">© 2026 Gabriel Henrique - Criação de Sites - Piranguçu MG - (35) 99900-4371 • Instagram @gabriel4567henrique</p>
</section>

<!-- BOTÃO FLUTUANTE -->
<a href="https://wa.me/5535999004371?text=Ol%C3%A1%20Gabriel!%20Vim%20pelo%20seu%20portf%C3%B3lio" target="_blank" class="fixed bottom-5 right-5 z-50 bg-[#25D366] w-14 h-14 rounded-full flex items-center justify-center shadow-2xl p-3">
  <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" class="w-full h-full">
</a>

<script>
lucide.createIcons();
gsap.registerPlugin(ScrollTrigger);
gsap.from(".hero-el",{y:50,opacity:0,duration:0.9,stagger:0.12,ease:"power3.out"});
document.querySelectorAll(".reveal").forEach(el=>{gsap.to(el,{opacity:1,y:0,duration:0.8,scrollTrigger:{trigger:el,start:"top 88%"}})});
document.querySelectorAll(".counter").forEach(el=>{
  let target=parseInt(el.dataset.count); let obj={v:0};
  gsap.to(obj,{v:target,duration:1.5,ease:"power2.out",onUpdate:()=>{el.textContent=Math.floor(obj.v)+(target===100?"%":"+");}});
});
const projetos=[
  {nome:"Novo Oeste - Moda Country",desc:"Site completo para loja de moda Country, Fashion e Infantil em Piranguçu. Catálogo, avaliações e botão de WhatsApp.",cat:"loja",img:"https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&q=80&auto=format&fit=crop",tag:"LOJA DE ROUPAS",link:"https://testes.great-site.net/clientes/Novo-oeste/"},
  {nome:"Salão Bella Vista",desc:"Landing page para salão de beleza com agendamento direto no WhatsApp, serviços e fotos dos trabalhos.",cat:"servico",img:"https://images.unsplash.com/photo-1560066984-138dadb4c035?w=800&q=80&auto=format&fit=crop",tag:"BELEZA",link:"#"},
  {nome:"Restaurante Sabor da Serra",desc:"Site com cardápio digital, fotos dos pratos e pedido direto no WhatsApp. Ideal para delivery local.",cat:"loja",img:"https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800&q=80&auto=format&fit=crop",tag:"RESTAURANTE",link:"#"},
  {nome:"Clínica Odonto Prime",desc:"Página para captação de pacientes com depoimentos, serviços e agendamento simplificado.",cat:"landing",img:"https://images.unsplash.com/photo-1629909613654-28e377c37b09?w=800&q=80&auto=format&fit=crop",tag:"SAÚDE",link:"#"},
  {nome:"Oficina Mecânica do João",desc:"Site institucional com serviços, localização no Google Maps e orçamento rápido pelo WhatsApp.",cat:"servico",img:"https://images.unsplash.com/photo-1625047509168-a7026f36de04?w=800&q=80&auto=format&fit=crop",tag:"SERVIÇOS",link:"#"},
  {nome:"Imobiliária Vista Verde",desc:"Catálogo de imóveis com fotos, filtros e contato direto com o corretor. Foco total em conversão.",cat:"landing",img:"https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800&q=80&auto=format&fit=crop",tag:"IMOBILIÁRIA",link:"#"},
];
function render(filtro="all"){
  const grid=document.getElementById("grid");
  grid.innerHTML="";
  projetos.filter(p=>filtro==="all"||p.cat===filtro).forEach(p=>{
    grid.innerHTML+=`<article class="card bg-white/[.04] border border-white/10 rounded-[24px] overflow-hidden">
      <div class="relative overflow-hidden"><img src="${p.img}" class="w-full h-56 object-cover" loading="lazy"><span class="absolute top-3 left-3 bg-white text-black text-[10px] font-black px-3 py-1 rounded-full">${p.tag}</span></div>
      <div class="p-5"><h3 class="font-display font-bold text-lg leading-tight">${p.nome}</h3><p class="text-zinc-400 text-sm mt-2 leading-relaxed">${p.desc}</p>
      <div class="flex gap-2 mt-4"><a href="${p.link}" target="_blank" class="flex-1 bg-white text-black py-2.5 rounded-full font-bold text-sm text-center">Ver Projeto</a><a href="https://wa.me/5535999004371?text=Quero%20um%20site%20igual%20ao%20${encodeURIComponent(p.nome)}" target="_blank" class="flex-1 bg-blue-600 py-2.5 rounded-full font-bold text-sm text-center">Quero Igual</a></div></div></article>`;
  });
}
function filtrar(cat,btn){
  document.querySelectorAll(".filtro").forEach(b=>{b.classList.remove("filter-active")});
  btn.classList.add("filter-active");
  render(cat);
}
function enviarWhats(e){
  e.preventDefault();
  const nome=document.getElementById("nome").value;
  const negocio=document.getElementById("negocio").value;
  const tipo=document.getElementById("tipo").value;
  const msg=`Olá Gabriel! Meu nome é ${nome}. Meu negócio é ${negocio}. Quero um site do tipo: ${tipo}. Pode me mandar a prévia grátis?`;
  window.open("https://wa.me/5535999004371?text="+encodeURIComponent(msg),"_blank");
}
render();
</script>
</body>
</html>