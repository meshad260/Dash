const dot = document.querySelector(".cursor-dot");
const ring = document.querySelector(".cursor-ring");

let mouseX = 0;
let mouseY = 0;
let ringX = 0;
let ringY = 0;

// Mouse movement
document.addEventListener("mousemove", (e) => {
    mouseX = e.clientX;
    mouseY = e.clientY;

    dot.style.left = mouseX + "px";
    dot.style.top = mouseY + "px";

    createParticle(mouseX, mouseY);
});

// Smooth follow animation
function animate() {
    ringX += (mouseX - ringX) * 0.15;
    ringY += (mouseY - ringY) * 0.15;

    ring.style.left = ringX - 20 + "px";
    ring.style.top = ringY - 20 + "px";

    requestAnimationFrame(animate);
}

animate();

// Create particles
function createParticle(x, y) {
    const particle = document.createElement("div");
    particle.classList.add("particle");

    particle.style.left = x + "px";
    particle.style.top = y + "px";

    // Random RGB color
    const colors = ["red", "orange", "yellow", "lime", "cyan", "blue", "violet"];
    particle.style.background = colors[Math.floor(Math.random() * colors.length)];

    document.body.appendChild(particle);

    setTimeout(() => {
        particle.remove();
    }, 600);
}

// Click animation
document.addEventListener("mousedown", () => {
    ring.classList.add("cursor-click");
});

document.addEventListener("mouseup", () => {
    ring.classList.remove("cursor-click");
});
const popup = document.getElementById("notifyPopup");

if(popup){

setTimeout(()=>{
popup.style.display="none";
},6000);

}