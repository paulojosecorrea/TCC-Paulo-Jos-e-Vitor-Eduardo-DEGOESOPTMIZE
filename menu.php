<?php /* Header + Menu */ ?>
<header class="header">
  <div class="container header-inner">
    <a class="brand" href="index.php" aria-label="Home">
      <span class="logo">D</span>
      <span>De Goes Optimize</span>
    </a>
    <button class="menu-button" data-open-menu aria-haspopup="dialog" aria-expanded="false" aria-controls="mainmenu">
      <span>Menu</span>
      <span class="bars" aria-hidden="true"></span>
    </button>
  </div>
</header>

<div id="mainmenu" class="overlay" role="dialog" aria-modal="true" aria-label="Menu principal">
  <div class="panel">
    <nav>
      <ul>
        <li><a href="projects.php">Projetos</a></li>
        <li><a href="about.php">Sobre</a></li>
        <li><a href="index.php#newsletter">Fale Conosco</a></li>
        <li><a href="contact.php">Contato</a></li>
      </ul>
    </nav>
    <div class="social">
      <a class="underline" href="https://instagram.com/degoesoptimize" target="_blank" rel="noopener">Instagram</a>
      <a class="underline" href="#" target="_blank" rel="noopener">Behance</a>
      <a class="underline" href="#" target="_blank" rel="noopener">Dribbble</a>
      <a class="underline" href="#" target="_blank" rel="noopener">LinkedIn</a>
    </div>
    <p class="muted" style="margin-top:24px"><a data-close-menu class="underline" href="#">Fechar</a></p>
  </div>
</div>
<button id="theme-toggle" class="theme-toggle" aria-label="Alternar tema">
  🌙
</button>
<script>
  // Seleciona o botão e o elemento <html>
  const themeToggle = document.getElementById('theme-toggle');
  const htmlElement = document.documentElement;

  // Verifica o tema salvo no localStorage
  const savedTheme = localStorage.getItem('theme');
  if (savedTheme) {
    htmlElement.classList.add(savedTheme);
    themeToggle.textContent = savedTheme === 'dark' ? '☀️' : '🌙';
  }

  // Alterna o tema ao clicar no botão
  themeToggle.addEventListener('click', () => {
    if (htmlElement.classList.contains('dark')) {
      htmlElement.classList.remove('dark');
      localStorage.setItem('theme', 'light');
      themeToggle.textContent = '🌙';
    } else {
      htmlElement.classList.add('dark');
      localStorage.setItem('theme', 'dark');
      themeToggle.textContent = '☀️';
    }
  });
</script>

<style>
  /* Estilos para os temas */
  :root {
    --background-color: #ffffff;
    --text-color: #000000;
  }

  .dark {
    --background-color: #121212;
    --text-color: #ffffff;
  }

  body {
    background-color: var(--background-color);
    color: var(--text-color);
    transition: background-color 0.3s, color 0.3s;
  }

  .theme-toggle {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
  }
</style>