export function initWorkflowScene(canvas, { reducedMotion = false } = {}) {
  if (!canvas) return { setStage: () => {}, destroy: () => {} };

  const ctx = canvas.getContext('2d');
  let activeStage = 0;
  let pulseProgress = 0;
  let rafId = 0;
  let isVisible = true;

  const nodes = [
    { label: '01', x: 0.1, y: 0.52 },
    { label: '02', x: 0.3, y: 0.28 },
    { label: '03', x: 0.5, y: 0.62 },
    { label: '04', x: 0.72, y: 0.32 },
    { label: '05', x: 0.9, y: 0.52 },
  ];

  const resize = () => {
    const parent = canvas.parentElement;
    if (!parent) return;
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    const w = parent.clientWidth - 64;
    const h = 210;
    canvas.width = Math.max(w, 260) * dpr;
    canvas.height = h * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  };
  resize();
  window.addEventListener('resize', resize, { passive: true });

  const observer = new IntersectionObserver(
    ([entry]) => { isVisible = entry.isIntersecting; },
    { threshold: 0.05 }
  );
  observer.observe(canvas);

  const draw = () => {
    rafId = requestAnimationFrame(draw);
    if (!isVisible) return;

    const w = canvas.width / Math.min(window.devicePixelRatio || 1, 2);
    const h = 210;
    ctx.clearRect(0, 0, w, h);

    if (!reducedMotion) {
      pulseProgress = (pulseProgress + 0.012) % 1;
    }

    // Draw connecting lines
    for (let i = 0; i < nodes.length - 1; i++) {
      const a = nodes[i];
      const b = nodes[i + 1];
      const ax = a.x * w;
      const ay = a.y * h;
      const bx = b.x * w;
      const by = b.y * h;

      ctx.beginPath();
      ctx.moveTo(ax, ay);
      ctx.lineTo(bx, by);
      const isLit = i < activeStage;
      ctx.strokeStyle = isLit ? '#6558E8' : 'rgba(101, 88, 232, 0.22)';
      ctx.lineWidth = isLit ? 3 : 2;
      ctx.stroke();

      // Traveling pulse dot on active segment
      if (i === Math.min(activeStage, nodes.length - 2) && !reducedMotion) {
        const px = ax + (bx - ax) * pulseProgress;
        const py = ay + (by - ay) * pulseProgress;
        ctx.beginPath();
        ctx.arc(px, py, 4.5, 0, Math.PI * 2);
        ctx.fillStyle = '#06B6D4';
        ctx.fill();
      }
    }

    // Draw stage nodes
    nodes.forEach((n, idx) => {
      const nx = n.x * w;
      const ny = n.y * h;
      const isActive = idx === activeStage;
      const isCompleted = idx < activeStage;

      if (isActive) {
        ctx.beginPath();
        ctx.arc(nx, ny, 24, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(101, 88, 232, 0.14)';
        ctx.fill();
      }

      ctx.beginPath();
      ctx.arc(nx, ny, isActive ? 17 : 14, 0, Math.PI * 2);
      ctx.fillStyle = isActive || isCompleted ? '#6558E8' : '#FFFFFF';
      ctx.fill();
      ctx.lineWidth = 2;
      ctx.strokeStyle = isActive || isCompleted ? '#6558E8' : '#CBD5E1';
      ctx.stroke();

      ctx.fillStyle = isActive || isCompleted ? '#FFFFFF' : '#475467';
      ctx.font = '700 11px "Space Grotesk", sans-serif';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillText(n.label, nx, ny);
    });
  };
  draw();

  return {
    setStage: (idx) => {
      activeStage = idx;
    },
    destroy: () => {
      cancelAnimationFrame(rafId);
      observer.disconnect();
      window.removeEventListener('resize', resize);
    },
  };
}
