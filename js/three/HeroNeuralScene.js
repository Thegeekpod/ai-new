import * as THREE from 'three';

export function initHeroNeuralScene(canvas, { isMobile = false, reducedMotion = false } = {}) {
  if (!canvas) return () => {};

  const renderer = new THREE.WebGLRenderer({
    canvas,
    antialias: !isMobile,
    alpha: true,
    powerPreference: 'high-performance',
  });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, isMobile ? 1.5 : 2));
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.2;

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(42, 1, 0.1, 100);
  camera.position.set(0, 0, 6.4);

  // Studio + Violet/Cyan Lighting
  scene.add(new THREE.AmbientLight(0xffffff, 1.9));

  const keyLight = new THREE.DirectionalLight(0xffffff, 2.4);
  keyLight.position.set(4, 6, 5);
  scene.add(keyLight);

  const violetLight = new THREE.PointLight(0x6558e8, 6, 16);
  violetLight.position.set(-3.5, 2.5, 3);
  scene.add(violetLight);

  const cyanLight = new THREE.PointLight(0x06b6d4, 6, 16);
  cyanLight.position.set(3.5, -2.5, 3);
  scene.add(cyanLight);

  const rootGroup = new THREE.Group();
  scene.add(rootGroup);

  // 1. Inner Glowing AI Crystal Prism Core (Octahedron + Iridescent Glass)
  const coreGeo = new THREE.OctahedronGeometry(1.12, 0);
  const coreMat = new THREE.MeshPhysicalMaterial({
    color: 0xeef2ff,
    roughness: 0.06,
    metalness: 0.08,
    transmission: 0.65,
    thickness: 0.9,
    ior: 1.5,
    iridescence: 1.0,
    iridescenceIOR: 1.4,
    clearcoat: 1.0,
    transparent: true,
    opacity: 0.88,
  });
  const crystalCore = new THREE.Mesh(coreGeo, coreMat);
  rootGroup.add(crystalCore);

  // Crisp glowing prism edges
  const coreEdgeGeo = new THREE.EdgesGeometry(coreGeo);
  const coreEdgeMat = new THREE.LineBasicMaterial({
    color: 0x6558e8,
    transparent: true,
    opacity: 0.75,
  });
  const crystalEdges = new THREE.LineSegments(coreEdgeGeo, coreEdgeMat);
  crystalEdges.scale.setScalar(1.015);
  rootGroup.add(crystalEdges);

  // 2. Twin Tilted Orbital AI Data Rings
  const ring1Geo = new THREE.TorusGeometry(1.75, 0.022, 16, 120);
  const ring1Mat = new THREE.MeshBasicMaterial({
    color: 0x6558e8,
    transparent: true,
    opacity: 0.55,
  });
  const ring1 = new THREE.Mesh(ring1Geo, ring1Mat);
  ring1.rotation.set(Math.PI / 3.2, 0.4, 0);
  rootGroup.add(ring1);

  const ring2Geo = new THREE.TorusGeometry(2.08, 0.018, 16, 120);
  const ring2Mat = new THREE.MeshBasicMaterial({
    color: 0x06b6d4,
    transparent: true,
    opacity: 0.48,
  });
  const ring2 = new THREE.Mesh(ring2Geo, ring2Mat);
  ring2.rotation.set(-Math.PI / 3.5, -0.5, 0.2);
  rootGroup.add(ring2);

  // 3. Open Neural Synapse Lattice (Visible & Luminous, No Opaque Shell)
  const nodeCount = isMobile ? 65 : 120;
  const nodePositions = [];
  const goldenRatio = (1 + Math.sqrt(5)) / 2;

  for (let i = 0; i < nodeCount; i++) {
    const theta = (2 * Math.PI * i) / goldenRatio;
    const phi = Math.acos(1 - (2 * (i + 0.5)) / nodeCount);
    const radius = 1.48 + (i % 4) * 0.16;
    nodePositions.push(
      new THREE.Vector3(
        radius * Math.sin(phi) * Math.cos(theta),
        radius * Math.sin(phi) * Math.sin(theta),
        radius * Math.cos(phi)
      )
    );
  }

  const nodeGeo = new THREE.BufferGeometry().setFromPoints(nodePositions);
  const nodeColors = new Float32Array(nodeCount * 3);
  const cViolet = new THREE.Color(0x6558e8);
  const cCyan = new THREE.Color(0x06b6d4);
  const tempColor = new THREE.Color();

  for (let i = 0; i < nodeCount; i++) {
    tempColor.copy(cViolet).lerp(cCyan, i / nodeCount);
    nodeColors[i * 3] = tempColor.r;
    nodeColors[i * 3 + 1] = tempColor.g;
    nodeColors[i * 3 + 2] = tempColor.b;
  }
  nodeGeo.setAttribute('color', new THREE.BufferAttribute(nodeColors, 3));

  const nodeMat = new THREE.PointsMaterial({
    size: isMobile ? 0.085 : 0.075,
    vertexColors: true,
    transparent: true,
    opacity: 0.95,
  });
  const nodePoints = new THREE.Points(nodeGeo, nodeMat);
  rootGroup.add(nodePoints);

  // Synapse connection lines
  const linePositions = [];
  const maxDist = isMobile ? 0.85 : 0.72;
  for (let i = 0; i < nodeCount; i++) {
    for (let j = i + 1; j < nodeCount; j++) {
      if (nodePositions[i].distanceTo(nodePositions[j]) < maxDist) {
        linePositions.push(
          nodePositions[i].x, nodePositions[i].y, nodePositions[i].z,
          nodePositions[j].x, nodePositions[j].y, nodePositions[j].z
        );
      }
    }
  }
  const lineGeo = new THREE.BufferGeometry();
  lineGeo.setAttribute('position', new THREE.Float32BufferAttribute(linePositions, 3));
  const lineMat = new THREE.LineBasicMaterial({
    color: 0x8b5cf6,
    transparent: true,
    opacity: 0.3,
  });
  const neuralLines = new THREE.LineSegments(lineGeo, lineMat);
  rootGroup.add(neuralLines);

  // 4. Orbiting Mini Glass Satellites
  const satGeo = new THREE.OctahedronGeometry(0.14, 0);
  const satMat = new THREE.MeshPhysicalMaterial({
    color: 0x06b6d4,
    roughness: 0.1,
    metalness: 0.1,
    transmission: 0.4,
    transparent: true,
    opacity: 0.85,
  });
  const satellites = [];
  for (let i = 0; i < 4; i++) {
    const sat = new THREE.Mesh(satGeo, satMat);
    sat.userData = { angle: (i * Math.PI) / 2, radius: 2.08, speed: 0.45 + i * 0.08 };
    rootGroup.add(sat);
    satellites.push(sat);
  }

  if (!reducedMotion) {
    rootGroup.scale.setScalar(0.86);
  }

  const resize = () => {
    const parent = canvas.parentElement;
    if (!parent) return;
    const w = parent.clientWidth || 400;
    const h = parent.clientHeight || 400;
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    renderer.setSize(w, h, false);
  };
  resize();
  window.addEventListener('resize', resize, { passive: true });

  const pointer = { x: 0, y: 0, targetX: 0, targetY: 0 };
  const onPointerMove = (e) => {
    const rect = canvas.getBoundingClientRect();
    pointer.targetX = ((e.clientX - rect.left) / rect.width - 0.5) * 0.65;
    pointer.targetY = ((e.clientY - rect.top) / rect.height - 0.5) * 0.65;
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

    const elapsed = clock.getElapsedTime();
    if (!reducedMotion) {
      rootGroup.scale.lerp(new THREE.Vector3(1, 1, 1), 0.05);
      pointer.x += (pointer.targetX - pointer.x) * 0.05;
      pointer.y += (pointer.targetY - pointer.y) * 0.05;

      crystalCore.rotation.y = elapsed * 0.35 + pointer.x;
      crystalCore.rotation.x = Math.sin(elapsed * 0.4) * 0.18 + pointer.y;
      crystalEdges.rotation.copy(crystalCore.rotation);

      nodePoints.rotation.y = -elapsed * 0.12 + pointer.x * 0.5;
      neuralLines.rotation.copy(nodePoints.rotation);

      ring1.rotation.z = elapsed * 0.28;
      ring2.rotation.z = -elapsed * 0.22;

      satellites.forEach((sat) => {
        const a = sat.userData.angle + elapsed * sat.userData.speed;
        sat.position.set(
          Math.cos(a) * sat.userData.radius,
          Math.sin(a * 1.3) * 0.65,
          Math.sin(a) * sat.userData.radius
        );
        sat.rotation.x = elapsed;
        sat.rotation.y = elapsed * 1.2;
      });
    }

    renderer.render(scene, camera);
  };
  animate();

  return () => {
    cancelAnimationFrame(rafId);
    observer.disconnect();
    window.removeEventListener('resize', resize);
    window.removeEventListener('pointermove', onPointerMove);
    coreGeo.dispose();
    coreMat.dispose();
    coreEdgeGeo.dispose();
    coreEdgeMat.dispose();
    ring1Geo.dispose();
    ring1Mat.dispose();
    ring2Geo.dispose();
    ring2Mat.dispose();
    nodeGeo.dispose();
    nodeMat.dispose();
    lineGeo.dispose();
    lineMat.dispose();
    satGeo.dispose();
    satMat.dispose();
    renderer.dispose();
  };
}
