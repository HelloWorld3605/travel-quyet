import * as THREE from "../vendor/three/build/three.module.js";
import { GLTFLoader } from "../vendor/three/examples/jsm/loaders/GLTFLoader.js";
import { OrbitControls } from "../vendor/three/examples/jsm/controls/OrbitControls.js";

const container = document.getElementById("hero-plane-viewer");

if (container) {
  const visibilityTarget = container.closest(".hero-slider-shell") || container;
  const query = new URLSearchParams(window.location.search);
  const DEBUG_3D =
    query.has("hero3dDebug") || localStorage.getItem("hero3dDebug") === "1";

  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;
  const hasFloatingMotion = !prefersReducedMotion;
  const scene = new THREE.Scene();
  const baseRotation = { x: -0.08, y: -0.9, z: -0.05 };
  const basePosition = { x: 0, y: 0 };
  const MODEL_VISUAL_SCALE = 4.5;
  const MAX_ROTATION_DELTA = 1 / 30;
  const CAMERA_DISTANCE_MULTIPLIER = {
    mobile: 3,
    desktop: 2.25,
  };
  const lookAtTarget = new THREE.Vector3(0, 0, 0);

  const renderer = new THREE.WebGLRenderer({
    alpha: true,
    antialias: true,
    powerPreference: "high-performance",
  });

  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
  renderer.outputColorSpace = THREE.SRGBColorSpace;
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.12;
  renderer.setClearColor(0x000000, 0);
  container.appendChild(renderer.domElement);

  const camera = new THREE.PerspectiveCamera(28, 1, 0.1, 100);
  const controls = new OrbitControls(camera, renderer.domElement);
  controls.enablePan = false;
  controls.enableZoom = false;
  controls.enableDamping = true;
  controls.dampingFactor = 0.055;
  controls.rotateSpeed = 0.72;
  controls.autoRotate = true;
  controls.autoRotateSpeed = 0.95;
  controls.minPolarAngle = Math.PI * 0.28;
  controls.maxPolarAngle = Math.PI * 0.66;
  controls.mouseButtons.RIGHT = THREE.MOUSE.ROTATE;
  controls.target.copy(lookAtTarget);

  renderer.domElement.style.cursor = "grab";
  renderer.domElement.style.pointerEvents = "auto";

  const ambientLight = new THREE.HemisphereLight(0xe0f2fe, 0x082f49, 2.8);
  scene.add(ambientLight);

  const keyLight = new THREE.DirectionalLight(0xffffff, 3.1);
  keyLight.position.set(9, 7, 10);
  scene.add(keyLight);

  const rimLight = new THREE.DirectionalLight(0x93c5fd, 2.2);
  rimLight.position.set(-10, 3, -6);
  scene.add(rimLight);

  const fillLight = new THREE.DirectionalLight(0xfef3c7, 1.35);
  fillLight.position.set(3, -2, 8);
  scene.add(fillLight);

  const planePivot = new THREE.Group();
  planePivot.position.set(basePosition.x, basePosition.y, 0);
  planePivot.rotation.set(baseRotation.x, baseRotation.y, baseRotation.z);
  scene.add(planePivot);

  const clock = new THREE.Clock(false);
  const loader = new GLTFLoader();
  const moduleScript = document.querySelector('script[src*="home-hero-3d.js"]');
  const moduleUrl = moduleScript
    ? moduleScript.src
    : new URL("assets/js/home-hero-3d.js", window.location.href).href;
  const modelUrl = new URL("../../plane_a340/scene.gltf", moduleUrl).href;
  let planeModel = null;
  let fallbackMesh = null;
  let planeRadius = 1;
  let frameHandle = null;
  let isInViewport = true;
  let isPageVisible = document.visibilityState !== "hidden";
  let isRenderingFrame = false;
  let floatingElapsed = 0;
  let resizeObserver = null;
  let visibilityObserver = null;

  function debugLog(...args) {
    if (DEBUG_3D) {
      console.log("[hero3d]", ...args);
    }
  }

  function showDebugState(message) {
    container.dataset.hero3d = message;
    debugLog("state:", message);
  }

  function getRenderSize() {
    const rect = container.getBoundingClientRect();
    let width = Math.round(rect.width);
    let height = Math.round(rect.height);

    if (width < 24 || height < 24) {
      const parentElement = container.parentElement;
      const parentRect = parentElement
        ? parentElement.getBoundingClientRect()
        : null;
      if (parentRect) {
        width = Math.round(parentRect.width * 0.52);
        height = Math.round(parentRect.height * 0.9);
      }
    }

    width = Math.max(width, 320);
    height = Math.max(height, 220);
    return { width, height };
  }

  function resizeRenderer() {
    const { width, height } = getRenderSize();
    const isMobile = width < 640;
    const cameraDistance =
      planeRadius *
      (isMobile
        ? CAMERA_DISTANCE_MULTIPLIER.mobile
        : CAMERA_DISTANCE_MULTIPLIER.desktop);

    renderer.setSize(width, height, false);
    camera.aspect = width / height;
    camera.near = 0.01;
    camera.far = Math.max(200, cameraDistance * 20);
    controls.target.copy(lookAtTarget);
    controls.minDistance = cameraDistance * 0.85;
    controls.maxDistance = cameraDistance * 1.25;
    camera.position.set(
      controls.target.x + (isMobile ? 0.08 : 0.16),
      controls.target.y + planeRadius * 0.18,
      controls.target.z + cameraDistance,
    );
    camera.lookAt(controls.target);
    camera.updateProjectionMatrix();
    controls.update();

    container.dataset.hero3dWidth = String(width);
    container.dataset.hero3dHeight = String(height);
    debugLog("container size:", width, height);
  }

  function ensureFallbackMesh() {
    if (fallbackMesh) {
      return;
    }

    const geo = new THREE.TorusKnotGeometry(0.8, 0.22, 160, 24);
    const mat = new THREE.MeshStandardMaterial({
      color: 0x67e8f9,
      emissive: 0x0ea5e9,
      emissiveIntensity: 0.28,
      metalness: 0.35,
      roughness: 0.42,
    });

    fallbackMesh = new THREE.Mesh(geo, mat);
    fallbackMesh.position.set(0, 0, 0);
    planePivot.add(fallbackMesh);
    planeRadius = 1.2;
    showDebugState("fallback");
  }

  function applyDebugView(modelRoot) {
    modelRoot.traverse((child) => {
      if (child.isMesh) {
        child.material = new THREE.MeshNormalMaterial();
      }
    });

    planePivot.position.set(0, 0, 0);
    planePivot.rotation.set(0, 0, 0);
    controls.target.set(0, 0, 0);
    camera.position.set(0, 0, 8);
    camera.lookAt(controls.target);
    camera.updateProjectionMatrix();
    controls.update();
    showDebugState("loaded-debug");
  }

  function renderFrame() {
    if (isRenderingFrame) {
      return;
    }

    isRenderingFrame = true;

    if (!planeModel && !fallbackMesh) {
      renderer.render(scene, camera);
      isRenderingFrame = false;
      return;
    }

    const deltaTime = Math.min(clock.getDelta(), MAX_ROTATION_DELTA);
    floatingElapsed += deltaTime;

    if (hasFloatingMotion) {
      planePivot.position.set(
        basePosition.x,
        basePosition.y + Math.sin(floatingElapsed * 0.88) * 0.05,
        0,
      );
    } else {
      planePivot.position.set(basePosition.x, basePosition.y, 0);
    }

    controls.update(deltaTime);

    renderer.render(scene, camera);
    isRenderingFrame = false;
  }

  function stopAnimation() {
    if (frameHandle !== null) {
      window.cancelAnimationFrame(frameHandle);
      frameHandle = null;
    }

    if (clock.running) {
      clock.stop();
    }
  }

  function animate() {
    if (!isInViewport || !isPageVisible) {
      stopAnimation();
      return;
    }

    frameHandle = window.requestAnimationFrame(animate);
    renderFrame();
  }

  function startAnimation() {
    if (!isInViewport || !isPageVisible || frameHandle !== null) {
      return;
    }

    clock.start();
    frameHandle = window.requestAnimationFrame(animate);
    renderFrame();
  }

  if (DEBUG_3D) {
    renderer.domElement.style.outline = "2px solid lime";
  }

  controls.addEventListener("start", () => {
    renderer.domElement.style.cursor = "grabbing";
  });

  controls.addEventListener("end", () => {
    renderer.domElement.style.cursor = "grab";

    if (frameHandle === null && isInViewport && isPageVisible) {
      renderFrame();
    }
  });

  controls.addEventListener("change", () => {
    if (
      frameHandle === null &&
      !isRenderingFrame &&
      isInViewport &&
      isPageVisible
    ) {
      renderFrame();
    }
  });

  container.dataset.hero3dUrl = modelUrl;
  debugLog("modelUrl:", modelUrl);

  loader.load(
    modelUrl,
    (gltf) => {
      debugLog("GLTF loaded", gltf);
      planeModel = gltf.scene;
      let meshCount = 0;

      planeModel.traverse((child) => {
        if (!child.isMesh || !child.material) {
          return;
        }

        meshCount += 1;
        child.frustumCulled = false;

        if (Array.isArray(child.material)) {
          child.material.forEach((material) => {
            if (material) {
              material.side = THREE.DoubleSide;
              material.needsUpdate = true;
            }
          });
        } else {
          child.material.side = THREE.DoubleSide;
          child.material.needsUpdate = true;
        }
      });

      container.dataset.hero3dMeshCount = String(meshCount);
      debugLog("meshCount =", meshCount);

      if (meshCount === 0) {
        ensureFallbackMesh();
        resizeRenderer();
        renderFrame();
        startAnimation();
        return;
      }

      const bounds = new THREE.Box3().setFromObject(planeModel);
      const size = bounds.getSize(new THREE.Vector3());
      const center = bounds.getCenter(new THREE.Vector3());
      const maxAxis = Math.max(size.x, size.y, size.z) || 1;
      const uniformScale = MODEL_VISUAL_SCALE / maxAxis;

      planeModel.position.sub(center);
      planeModel.scale.setScalar(uniformScale);
      planeModel.rotation.set(0, Math.PI * 0.96, 0);
      planePivot.position.set(basePosition.x, basePosition.y, 0);
      planePivot.rotation.set(baseRotation.x, baseRotation.y, baseRotation.z);
      planePivot.add(planeModel);

      const normalizedBounds = new THREE.Box3().setFromObject(planePivot);
      const sphere = normalizedBounds.getBoundingSphere(new THREE.Sphere());
      planeRadius = Math.max(sphere.radius, 1.2);
      lookAtTarget.copy(sphere.center);

      if (DEBUG_3D && query.has("hero3dFlat")) {
        applyDebugView(planeModel);
      }

      resizeRenderer();
      renderFrame();
      container.style.opacity = "1";
      showDebugState("loaded");
      startAnimation();
    },
    (progress) => {
      if (DEBUG_3D && progress.total) {
        const percent = ((progress.loaded / progress.total) * 100).toFixed(1);
        debugLog(`loading ${percent}%`);
      }
    },
    (error) => {
      console.error("Hero 3D failed to load:", error);
      showDebugState("error");
      container.style.opacity = "0";
    },
  );

  function handleViewportChange() {
    resizeRenderer();
    if (frameHandle === null && isInViewport && isPageVisible) {
      renderFrame();
    }
  }

  function handleVisibilityChange(entries) {
    const firstEntry = entries[0];
    isInViewport = firstEntry ? firstEntry.isIntersecting : true;

    if (isInViewport) {
      startAnimation();
    } else {
      stopAnimation();
    }
  }

  function handleDocumentVisibilityChange() {
    isPageVisible = document.visibilityState !== "hidden";

    if (isPageVisible) {
      startAnimation();
    } else {
      stopAnimation();
    }
  }

  if (typeof ResizeObserver === "function") {
    resizeObserver = new ResizeObserver(handleViewportChange);
    resizeObserver.observe(container);
  } else {
    window.addEventListener("resize", handleViewportChange);
  }

  if (typeof IntersectionObserver === "function") {
    visibilityObserver = new IntersectionObserver(handleVisibilityChange, {
      threshold: 0.12,
    });
    visibilityObserver.observe(visibilityTarget);
  }

  document.addEventListener("visibilitychange", handleDocumentVisibilityChange);

  showDebugState("booting");

  window.addEventListener("beforeunload", () => {
    stopAnimation();

    if (visibilityObserver) {
      visibilityObserver.disconnect();
    }

    if (resizeObserver) {
      resizeObserver.disconnect();
    } else {
      window.removeEventListener("resize", handleViewportChange);
    }

    document.removeEventListener(
      "visibilitychange",
      handleDocumentVisibilityChange,
    );
    controls.dispose();
    renderer.dispose();
  });
}
