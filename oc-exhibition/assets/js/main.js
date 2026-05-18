/* ============================================================
   OC 原创角色展览馆 — 主脚本
   包含：参天大树动画 / 浮动粒子 / 侧边栏 / 滚动动画
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

  initSidebar();
  initTreeCanvas();
  initParticles();
  initScrollAnimations();
  initSmoothScroll();
});

/* ---- 侧边栏 ---- */

function initSidebar() {
  const hamburger = document.querySelector('.hamburger');
  const sidebar = document.querySelector('.sidebar');
  const overlay = document.querySelector('.sidebar-overlay');

  if (!hamburger || !sidebar) return;

  hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('open');
    sidebar.classList.toggle('open');
    if (overlay) overlay.classList.toggle('show');
  });

  if (overlay) {
    overlay.addEventListener('click', () => {
      hamburger.classList.remove('open');
      sidebar.classList.remove('open');
      overlay.classList.remove('show');
    });
  }
}

/* ---- 参天大树动画 ---- */

function initTreeCanvas() {
  const canvas = document.querySelector('.tree-canvas');
  if (!canvas) return;

  const ctx = canvas.getContext('2d');
  let w, h;
  let particles = [];
  const maxParticles = 80;
  let time = 0;

  function resize() {
    const hero = canvas.parentElement;
    w = canvas.width = hero.offsetWidth;
    h = canvas.height = hero.offsetHeight;
  }

  resize();
  window.addEventListener('resize', resize);

  const trunkBase = { x: 0.5, y: 0.85 };

  function branch(x1, y1, len, angle, depth, maxDepth) {
    const x2 = x1 + len * Math.cos(angle);
    const y2 = y1 - len * Math.sin(angle);

    const alpha = 0.35 - depth * 0.05;
    const thickness = Math.max(0.5, (maxDepth - depth) * 1.2);

    ctx.beginPath();
    ctx.moveTo(x1 * w, y1 * h);
    ctx.lineTo(x2 * w, y2 * h);
    ctx.strokeStyle = `rgba(90, 75, 110, ${alpha})`;
    ctx.lineWidth = thickness;
    ctx.lineCap = 'round';
    ctx.stroke();

    const sway = Math.sin(time * 0.02 + depth * 0.5 + angle) * 0.004 * (maxDepth - depth);

    if (depth < maxDepth) {
      const newLen = len * (0.65 + Math.random() * 0.1);
      const spread = 0.35 + Math.random() * 0.2;
      branch(x2, y2, newLen, angle + sway - spread, depth + 1, maxDepth);
      branch(x2, y2, newLen, angle + sway + spread, depth + 1, maxDepth);
    }

    if (depth === maxDepth) {
      for (let i = 0; i < 3; i++) {
        const lx = x2 + (Math.random() - 0.5) * 0.04;
        const ly = y2 + (Math.random() - 0.5) * 0.04;
        ctx.beginPath();
        ctx.arc(lx * w, ly * h, 1.5 + Math.random() * 2, 0, Math.PI * 2);
        const colors = ['rgba(139,125,170,0.8)', 'rgba(201,160,184,0.7)', 'rgba(232,213,196,0.6)', 'rgba(180,200,180,0.6)'];
        ctx.fillStyle = colors[Math.floor(Math.random() * colors.length)];
        ctx.fill();
      }
    }
  }

  for (let i = 0; i < maxParticles; i++) {
    particles.push({
      x: Math.random(),
      y: Math.random(),
      r: 0.4 + Math.random() * 1.2,
      vx: (Math.random() - 0.5) * 0.001,
      vy: -0.0005 - Math.random() * 0.0015,
      life: Math.random(),
      maxLife: 0.6 + Math.random() * 0.4,
      hue: [260, 310, 35, 140][Math.floor(Math.random() * 4)],
    });
  }

  function draw() {
    ctx.clearRect(0, 0, w, h);

    const treeCenterX = trunkBase.x + Math.sin(time * 0.012) * 0.015;
    const treeCenterY = trunkBase.y;
    const maxDepth = 10;

    /* trunk */
    const trunkHeight = 0.38;
    const trunkTopY = treeCenterY - trunkHeight;
    const trunkTopX = treeCenterX + Math.sin(time * 0.01) * 0.01;

    const grad = ctx.createLinearGradient(treeCenterX * w, treeCenterY * h, trunkTopX * w, trunkTopY * h);
    grad.addColorStop(0, 'rgba(70, 55, 90, 0.4)');
    grad.addColorStop(0.5, 'rgba(90, 70, 110, 0.35)');
    grad.addColorStop(1, 'rgba(110, 90, 130, 0.3)');

    ctx.beginPath();
    ctx.moveTo((treeCenterX - 0.025) * w, treeCenterY * h);
    ctx.lineTo((trunkTopX - 0.008) * w, trunkTopY * h);
    ctx.lineTo((trunkTopX + 0.008) * w, trunkTopY * h);
    ctx.lineTo((treeCenterX + 0.025) * w, treeCenterY * h);
    ctx.closePath();
    ctx.fillStyle = grad;
    ctx.fill();

    /* roots */
    ctx.beginPath();
    ctx.moveTo((treeCenterX - 0.025) * w, treeCenterY * h);
    ctx.quadraticCurveTo((treeCenterX - 0.08) * w, (treeCenterY + 0.04) * h, (treeCenterX - 0.06) * w, (treeCenterY + 0.06) * h);
    ctx.lineTo((treeCenterX - 0.01) * w, treeCenterY * h);
    ctx.fillStyle = 'rgba(70, 55, 90, 0.25)';
    ctx.fill();

    ctx.beginPath();
    ctx.moveTo((treeCenterX + 0.025) * w, treeCenterY * h);
    ctx.quadraticCurveTo((treeCenterX + 0.08) * w, (treeCenterY + 0.04) * h, (treeCenterX + 0.06) * w, (treeCenterY + 0.06) * h);
    ctx.lineTo((treeCenterX + 0.01) * w, treeCenterY * h);
    ctx.fill();

    /* branches */
    const startLen = 0.16;
    branch(trunkTopX, trunkTopY, startLen, Math.PI * 0.5, 0, maxDepth);
    branch(trunkTopX, trunkTopY, startLen * 0.85, Math.PI * 0.35, 0, maxDepth);
    branch(trunkTopX, trunkTopY, startLen * 0.85, Math.PI * 0.65, 0, maxDepth);

    /* glowing particles */
    particles.forEach(p => {
      p.x += p.vx;
      p.y += p.vy;
      p.life += 0.003;

      if (p.life > p.maxLife || p.y < 0.05 || p.y > 0.95) {
        p.x = trunkTopX + (Math.random() - 0.5) * 0.4;
        p.y = trunkTopY - Math.random() * 0.1;
        p.life = 0;
      }

      const alpha = p.life < 0.1 ? p.life / 0.1 : p.life > p.maxLife * 0.8 ? (p.maxLife - p.life) / (p.maxLife * 0.2) : 1;
      const glowAlpha = alpha * 0.7;
      const hueColor = `hsla(${p.hue}, 40%, 70%, ${glowAlpha})`;

      ctx.beginPath();
      ctx.arc(p.x * w, p.y * h, p.r * 2.5, 0, Math.PI * 2);
      ctx.fillStyle = hueColor;
      ctx.fill();

      ctx.beginPath();
      ctx.arc(p.x * w, p.y * h, p.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(255,255,255,${glowAlpha * 0.8})`;
      ctx.fill();
    });

    /* ground glow */
    const groundGlow = ctx.createRadialGradient(treeCenterX * w, treeCenterY * h, 0, treeCenterX * w, treeCenterY * h, w * 0.15);
    groundGlow.addColorStop(0, 'rgba(139,125,170,0.12)');
    groundGlow.addColorStop(1, 'rgba(139,125,170,0)');
    ctx.fillStyle = groundGlow;
    ctx.fillRect(0, 0, w, h);

    time++;
    requestAnimationFrame(draw);
  }

  draw();
}

/* ---- 浮动粒子 ---- */

function initParticles() {
  const container = document.querySelector('.particles-container');
  if (!container) return;

  const colors = [
    'rgba(139,125,170,0.5)',
    'rgba(201,160,184,0.4)',
    'rgba(232,213,196,0.35)',
    'rgba(180,200,180,0.35)',
  ];

  function createParticle() {
    const el = document.createElement('div');
    el.classList.add('particle');
    el.style.left = Math.random() * 100 + '%';
    el.style.bottom = '-10px';
    el.style.width = (2 + Math.random() * 5) + 'px';
    el.style.height = el.style.width;
    el.style.background = colors[Math.floor(Math.random() * colors.length)];
    el.style.animationDuration = (5 + Math.random() * 12) + 's';
    el.style.animationDelay = Math.random() * 3 + 's';
    container.appendChild(el);

    el.addEventListener('animationend', () => el.remove());
  }

  setInterval(() => {
    if (container.children.length < 30) createParticle();
  }, 400);

  for (let i = 0; i < 15; i++) {
    setTimeout(createParticle, i * 300);
  }
}

/* ---- 滚动入场动画 ---- */

function initScrollAnimations() {
  const cards = document.querySelectorAll('.card:not(.no-animate)');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '0';
        entry.target.style.transform = 'translateY(30px)';
        entry.target.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';

        requestAnimationFrame(() => {
          setTimeout(() => {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }, i * 80);
        });

        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

  cards.forEach(card => observer.observe(card));
}

/* ---- 平滑滚动 ---- */

function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  const scrollHint = document.querySelector('.hero-scroll-hint');
  if (scrollHint) {
    scrollHint.addEventListener('click', () => {
      const cardsSection = document.querySelector('#cards-section');
      if (cardsSection) {
        cardsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  }
}

/* ---- Toast 通知 ---- */

function showToast(message, type = 'success') {
  const existing = document.querySelector('.toast');
  if (existing) existing.remove();

  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.textContent = message;
  document.body.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transition = 'opacity 0.3s';
    setTimeout(() => toast.remove(), 300);
  }, 3000);
}

/* ---- 确认对话框 ---- */

function confirmDelete(url) {
  if (confirm('确定要删除此项吗？此操作不可撤销。')) {
    window.location.href = url;
  }
}