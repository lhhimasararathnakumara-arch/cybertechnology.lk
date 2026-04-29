document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('hero-3d-canvas');
    if (!canvas) return;

    const container = document.getElementById('hero-3d-canvas-container');

    // Create scene
    const scene = new THREE.Scene();

    // Create camera
    const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
    camera.position.z = 5;

    // Create renderer
    const renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);

    // Particles
    const particlesGeometry = new THREE.BufferGeometry();
    const particlesCount = 1500;
    
    const posArray = new Float32Array(particlesCount * 3);
    const colorArray = new Float32Array(particlesCount * 3);

    // Colors: Primary (#3b82f6) and Secondary (#8b5cf6)
    const colorData = [
        new THREE.Color(0x3b82f6),
        new THREE.Color(0x8b5cf6),
        new THREE.Color(0x60a5fa)
    ];

    for (let i = 0; i < particlesCount * 3; i++) {
        // Spread particles on a sphere surface or cube
        // Simple random spread
        posArray[i] = (Math.random() - 0.5) * 10;
        
        if(i % 3 === 0) {
            const randomColor = colorData[Math.floor(Math.random() * colorData.length)];
            colorArray[i] = randomColor.r;
            colorArray[i+1] = randomColor.g;
            colorArray[i+2] = randomColor.b;
        }
    }

    // Better sphere distribution
    for (let i = 0; i < particlesCount; i++) {
        const theta = Math.random() * Math.PI * 2;
        const phi = Math.acos((Math.random() * 2) - 1);
        const radius = 3 + Math.random(); // Add some depth
        
        posArray[i * 3] = radius * Math.sin(phi) * Math.cos(theta); // x
        posArray[(i * 3) + 1] = radius * Math.sin(phi) * Math.sin(theta); // y
        posArray[(i * 3) + 2] = radius * Math.cos(phi); // z
    }

    particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
    particlesGeometry.setAttribute('color', new THREE.BufferAttribute(colorArray, 3));

    const particlesMaterial = new THREE.PointsMaterial({
        size: 0.03,
        vertexColors: true,
        transparent: true,
        opacity: 0.8,
        blending: THREE.AdditiveBlending
    });

    const particleMesh = new THREE.Points(particlesGeometry, particlesMaterial);
    scene.add(particleMesh);

    // Add some soft rotation
    let rotX = 0;
    let rotY = 0;

    // Mouse Interaction
    let mouseX = 0;
    let mouseY = 0;
    let targetX = 0;
    let targetY = 0;
    const windowHalfX = window.innerWidth / 2;
    const windowHalfY = window.innerHeight / 2;

    document.addEventListener('mousemove', (event) => {
        mouseX = (event.clientX - windowHalfX);
        mouseY = (event.clientY - windowHalfY);
    });

    // Handle Resize
    window.addEventListener('resize', () => {
        if (!container) return;
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });

    // Animation Loop
    const clock = new THREE.Clock();

    const animate = () => {
        requestAnimationFrame(animate);

        const elapsedTime = clock.getElapsedTime();

        targetX = mouseX * 0.001;
        targetY = mouseY * 0.001;

        // Base rotation + mouse interaction
        particleMesh.rotation.y += 0.002;
        particleMesh.rotation.x += 0.001;
        
        // Smooth mouse follow
        particleMesh.rotation.y += 0.05 * (targetX - particleMesh.rotation.y);
        particleMesh.rotation.x += 0.05 * (targetY - particleMesh.rotation.x);

        // Gentle floating effect
        particleMesh.position.y = Math.sin(elapsedTime * 0.5) * 0.2;

        renderer.render(scene, camera);
    };

    animate();
});
