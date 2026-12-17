import * as THREE from 'three';

export function initIndustryMatrixScene(canvas, { isMobile = false, reducedMotion = false } = {}) {
  if (!canvas) return { pulse: () => {}, destroy: () => {} };

  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({
      canvas,
      antialias: !isMobile,
      alpha: true,
      powerPreference: 'high-performance',
    });
  } catch {
    canvas.style.display = 'none';
    return { pulse: () => {}, destroy: () => {} };
  }

  renderer.setPixelRatio(Math.min(window.devicePixelRatio, isMobile ? 1.5 : 2));

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(40, 1, 0.1, 100);
  camera.position.set(0, 2.1, 5.2);
  camera.lookAt(0, -0.1, 0);

  scene.add(new THREE.AmbientLight(0xffffff, 1.8));
  const keyLight = new THREE.DirectionalLight(0xffffff, 1.6);
  keyLight.position.set(3, 5, 4);
  scene.add(keyLight);

  const purpleLight = new THREE.PointLight(0x7955f5, 5, 14);
  purpleLight.position.set(-2.5, 2.5, 2.5);
  scene.add(purpleLight);

  const cyanLight = new THREE.PointLight(0x16c7d9, 5, 14);
  cyanLight.position.set(2.5, 1.8, 2.5);
  scene.add(cyanLight);

  const matrixGroup = new THREE.Group();
  matrixGroup.rotation.x = 0.22;
  scene.add(matrixGroup);

  // Crisp Isometric 3D Tiles + Glowing Edge Outlines
  const cols = isMobile ? 5 : 7;
  const rows = isMobile ? 4 : 5;
  const total = cols * rows;
  const tileGeo = new THREE.BoxGeometry(0.46, 0.1, 0.46);
  const tileMat = new THREE.MeshStandardMaterial({
    color: 0xede9fe,
    roughness: 0.18,
    metalness: 0.12,
    transparent: true,
    opacity: 0.72,
  });
  const tiles = new THREE.InstancedMesh(tileGeo, tileMat, total);
  matrixGroup.add(tiles);

  const edgeGeo = new THREE.EdgesGeometry(tileGeo);
  const edgeMat = new THREE.LineBasicMaterial({
    color: 0x7955f5,
    transparent: true,
    opacity: 0.26,
  });

  // Subtle glowing wireframe grid underneath
  const gridHelper = new THREE.GridHelper(5.2, 12, 0x7955f5, 0x16c7d9);
  gridHelper.position.y = -0.82;
  gridHelper.material.transparent = true;
  gridHelper.material.opacity = 0.16;
  matrixGroup.add(gridHelper);

  // Rising glowing data nodes (InstancedMesh spheres)
  const pCount = isMobile ? 16 : 32;
  const pGeo = new THREE.SphereGeometry(0.055, 10, 10);
  const pMat = new THREE.MeshBasicMaterial({ color: 0x16c7d9, transparent: true, opacity: 0.78 });
  const streamSpheres = new THREE.InstancedMesh(pGeo, pMat, pCount);
  matrixGroup.add(streamSpheres);

  const streamData = [];
  for (let i = 0; i < pCount; i++) {
    streamData.push({
      x: (Math.random() - 0.5) * 4.2,
      y: Math.random() * 2.4 - 1.0,
      z: (Math.random() - 0.5) * 2.8,
      speed: 0.012 + Math.random() * 0.014,
      scale: 0.65 + Math.random() * 0.65,
    });
  }

  const dummy = new THREE.Object3D();
  let boost = 0;

  const pulse = () => {
    boost = 1.0;
  };

  const pointer = { x: 0, y: 0, tx: 0, ty: 0 };
  const parentEl = canvas.parentElement;
  const onPointerMove = (e) => {
    if (!parentEl) return;
    const rect = parentEl.getBoundingClientRect();
    pointer.tx = ((e.clientX - rect.left) / rect.width - 0.5) * 0.25;
    pointer.ty = ((e.clientY - rect.top) / rect.height - 0.5) * 0.15;
  };
  const onPointerLeave = () => {
    pointer.tx = 0;
    pointer.ty = 0;
  };
  parentEl?.addEventListener('pointermove', onPointerMove, { passive: true });
  parentEl?.addEventListener('pointerleave', onPointerLeave, { passive: true });

  const resize = () => {
    if (!parentEl) return;
    const w = parentEl.clientWidth || 400;
    const h = parentEl.clientHeight || 440;
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    renderer.setSize(w, h, false);
  };
  resize();
  const resizeObserver = new ResizeObserver(resize);
  if (parentEl) resizeObserver.observe(parentEl);

  let isVisible = true;
  const visObserver = new IntersectionObserver(
    ([entry]) => { isVisible = entry.isIntersecting; },
    { threshold: 0.05 }
  );
  visObserver.observe(canvas);

  let rafId = 0;
  const clock = new THREE.Clock();

  const animate = () => {
    rafId = requestAnimationFrame(animate);
    if (!isVisible) return;
    const t = clock.getElapsedTime();

    if (!reducedMotion) {
      boost *= 0.94;
      pointer.x += (pointer.tx - pointer.x) * 0.06;
      pointer.y += (pointer.ty - pointer.y) * 0.06;

      matrixGroup.rotation.y = Math.sin(t * 0.25) * 0.12 + pointer.x;
      matrixGroup.rotation.x = 0.22 + pointer.y;

      let idx = 0;
      for (let ix = 0; ix < cols; ix++) {
        for (let iz = 0; iz < rows; iz++) {
          const x = (ix - (cols - 1) / 2) * 0.76;
          const z = (iz - (rows - 1) / 2) * 0.76;
          const wave = Math.sin(ix * 0.65 + t * 1.45) * Math.cos(iz * 0.65 + t * 1.15);
          dummy.position.set(x, wave * (0.18 + boost * 0.16) - 0.52, z);
          dummy.rotation.y = t * 0.22 + ix * 0.08;
          dummy.scale.setScalar(1 + boost * 0.08);
          dummy.updateMatrix();
          tiles.setMatrixAt(idx++, dummy.matrix);
        }
      }
      tiles.instanceMatrix.needsUpdate = true;

      for (let i = 0; i < pCount; i++) {
        const s = streamData[i];
        s.y += s.speed * (1 + boost * 1.6);
        if (s.y > 1.4) s.y = -1.0;
        dummy.position.set(s.x, s.y, s.z);
        dummy.rotation.set(0, 0, 0);
        dummy.scale.setScalar(s.scale * (1 + boost * 0.3));
        dummy.updateMatrix();
        streamSpheres.setMatrixAt(i, dummy.matrix);
      }
      streamSpheres.instanceMatrix.needsUpdate = true;
    }

    renderer.render(scene, camera);
  };
  animate();

  return {
    pulse,
    destroy: () => {
      cancelAnimationFrame(rafId);
      resizeObserver.disconnect();
      visObserver.disconnect();
      parentEl?.removeEventListener('pointermove', onPointerMove);
      parentEl?.removeEventListener('pointerleave', onPointerLeave);
      tileGeo.dispose();
      tileMat.dispose();
      edgeGeo.dispose();
      edgeMat.dispose();
      gridHelper.geometry.dispose();
      gridHelper.material.dispose();
      pGeo.dispose();
      pMat.dispose();
      renderer.dispose();
    },
  };
}
