import * as THREE from 'three';

export function initCTAScene(canvas, { isMobile = false, reducedMotion = false } = {}) {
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
  camera.position.set(0, 0, 5.5);

  scene.add(new THREE.AmbientLight(0xffffff, 1.6));
  const key = new THREE.DirectionalLight(0xffffff, 2.2);
  key.position.set(3, 4, 5);
  scene.add(key);

  const lViolet = new THREE.PointLight(0x6558e8, 5, 16);
  lViolet.position.set(-3, 2, 3);
  scene.add(lViolet);

  const lCyan = new THREE.PointLight(0x06b6d4, 5, 16);
  lCyan.position.set(3, -2, 3);
  scene.add(lCyan);

  const group = new THREE.Group();
  scene.add(group);

  // Iridescent 3D Glass Portal (TorusKnot + Orbital Ring)
  const knotGeo = new THREE.TorusKnotGeometry(1.15, 0.34, isMobile ? 96 : 160, 28);
  const knotMat = new THREE.MeshPhysicalMaterial({
    color: 0xf4f6fb,
    roughness: 0.08,
    metalness: 0.06,
    transmission: 0.78,
    thickness: 0.9,
    ior: 1.45,
    iridescence: 1.0,
    iridescenceIOR: 1.38,
    clearcoat: 1.0,
    transparent: true,
    opacity: 0.85,
  });
  const portalMesh = new THREE.Mesh(knotGeo, knotMat);
  group.add(portalMesh);

  const ringGeo = new THREE.TorusGeometry(1.95, 0.025, 16, 100);
  const ringMat = new THREE.MeshBasicMaterial({
    color: 0x6558e8,
    transparent: true,
    opacity: 0.45,
  });
  const ringMesh = new THREE.Mesh(ringGeo, ringMat);
  ringMesh.rotation.x = Math.PI / 3;
  group.add(ringMesh);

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

  const pointer = { x: 0, y: 0, tx: 0, ty: 0 };
  const onPointerMove = (e) => {
    pointer.tx = (e.clientX / window.innerWidth - 0.5) * 0.6;
    pointer.ty = (e.clientY / window.innerHeight - 0.5) * 0.6;
  };
  window.addEventListener('pointermove', onPointerMove, { passive: true });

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
      pointer.x += (pointer.tx - pointer.x) * 0.05;
      pointer.y += (pointer.ty - pointer.y) * 0.05;

      portalMesh.rotation.x = t * 0.22 + pointer.y;
      portalMesh.rotation.y = t * 0.32 + pointer.x;
      ringMesh.rotation.z = t * 0.25;
      ringMesh.rotation.y = Math.sin(t * 0.4) * 0.35;
    }

    renderer.render(scene, camera);
  };
  animate();

  return () => {
    cancelAnimationFrame(rafId);
    observer.disconnect();
    window.removeEventListener('resize', resize);
    window.removeEventListener('pointermove', onPointerMove);
    knotGeo.dispose();
    knotMat.dispose();
    ringGeo.dispose();
    ringMat.dispose();
    renderer.dispose();
  };
}
