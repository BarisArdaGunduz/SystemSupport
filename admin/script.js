window.addEventListener("load", function () {
    const loader = document.getElementById("loader");

    setTimeout(() => {
        loader.classList.add("hide");
    }, 700);

    const counters = document.querySelectorAll(".counter");

    counters.forEach(counter => {
        const target = Number(counter.getAttribute("data-target"));
        let current = 0;
        const speed = Math.max(1, Math.floor(target / 40));

        const updateCounter = () => {
            if (current < target) {
                current += speed;
                if (current > target) current = target;
                counter.textContent = current;
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };

        updateCounter();
    });
});

document.querySelectorAll(".stat-card").forEach(card => {
    card.addEventListener("mousemove", function (e) {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        card.style.background = `radial-gradient(circle at ${x}px ${y}px, rgba(255,248,212,0.95), rgba(255,255,255,0.86))`;
    });

    card.addEventListener("mouseleave", function () {
        card.style.background = "rgba(255, 255, 255, 0.82)";
    });
});