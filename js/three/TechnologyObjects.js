import * as THREE from 'three';

export function initTechnologyObjects(canvas, { isMobile = false, reducedMotion = false } = {}) {
  if (!canvas) return () => {};

  const renderer = new THREE.WebGLRenderer({
    canvas,
    antialias: !isMobile,
    alpha: true,
    powerPreference: 'high-performance',
  });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, isMobile ? 1.5 : 2));

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(42, 1, 0.1, 100);
  camera.position.set(0, 0, 6.2);

  scene.add(new THREE.AmbientLight(0xffffff, 1.6));
  const dir = new THREE.DirectionalLight(0xffffff, 2.0);
  dir.position.set(4, 5, 5);
  scene.add(dir);

  const l1 = new THREE.PointLight(0x6558e8, 4, 15);
  l1.position.set(-3, 2, 3);
  scene.add(l1);

  const l2 = new THREE.PointLight(0x06b6d4, 4, 15);
  l2.position.set(3, -2, 3);
  scene.add(l2);

  const cubes = [];
  const boxGeo = new THREE.BoxGeometry(1.15, 1.15, 1.15);
  const edgeGeo = new THREE.EdgesGeometry(boxGeo);

  const specs = [
    { pos: [-1.1, 0.85, 0], color: 0x6558e8, speed: 0.45 },
    { pos: [1.15, 0.65, -0.4], color: 0x06b6d4, speed: 0.35 },
    { pos: [0, -0.15, 0.55], color: 0x8b5cf6, speed: 0.5 },
    { pos: [-1.0, -1.0, -0.3], color: 0x06b6d4, speed: 0.38 },
    { pos: [1.05, -0.95, 0.2], color: 0x6558e8, speed: 0.42 },
  ];

  specs.forEach((s, idx) => {
    const group = new THREE.Group();
    const mat = new THREE.MeshPhysicalMaterial({
      color: 0xffffff,
      roughness: 0.1,
      metalness: 0.05,
      transmission: 0.7,
      iridescence: 0.9,
      transparent: true,
      opacity: 0.65,
    });
    const mesh = new THREE.Mesh(boxGeo, mat);
    const lineMat = new THREE.LineBasicMaterial({ color: s.color, transparent: true, opacity: 0.6 });
    const wire = new THREE.LineSegments(edgeGeo, lineMat);
    group.add(mesh, wire);
    group.position.set(...s.pos);
    group.userData = { baseY: s.pos[1], speed: s.speed, offset: idx * 1.3 };
    scene.add(group);
    cubes.push({ group, mat, lineMat });
  });

  const resize = () => {
    const parent = canvas.parentElement;
    if (!parent) return;
    const w = parent.clientWidth || 350;
    const h = parent.clientHeight || 350;
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    renderer.setSize(w, h, false);
  };
  resize();
  window.addEventListener('resize', resize, { passive: true });

  let isVisible = true;
  const observer = new IntersectionObserver(
    ([entry]) => { isVisible = entry.isIntersecting; },
    { threshold: 0.05 }
  );
  observer.observe(canvas);

  let rafId = 0;
  const clock = new THREE.Clock();

  const animate = () => {
    rafId = requestAnimationFrame(animate);
    if (!isVisible) return;
    const t = clock.getElapsedTime();

    if (!reducedMotion) {
      cubes.forEach(({ group }) => {
        const { baseY, speed, offset } = group.userData;
        group.rotation.x = t * speed * 0.6 + offset;
        group.rotation.y = t * speed + offset;
        group.position.y = baseY + Math.sin(t * 1.2 + offset) * 0.14;
      });
    }
    renderer.render(scene, camera);
  };
  animate();

  return () => {
    cancelAnimationFrame(rafId);
    observer.disconnect();
    window.removeEventListener('resize', resize);
    boxGeo.dispose();
    edgeGeo.dispose();
    cubes.forEach((c) => { c.mat.dispose(); c.lineMat.dispose(); });
    renderer.dispose();
  };
}
