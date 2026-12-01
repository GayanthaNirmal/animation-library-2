document.addEventListener("DOMContentLoaded", () => {
  // Only run if GSAP and ScrollTrigger are loaded
  if (typeof gsap === "undefined") return;

  gsap.registerPlugin(ScrollTrigger);

  // 1. Headline reveal animation
  const headlineWords = document.querySelectorAll(".headline .word > span");
  if (headlineWords.length > 0) {
    gsap.to(headlineWords, {
      y: "0%",
      duration: 1.2,
      ease: "power4.out",
      stagger: 0.08,
    });
  }

  // 2. Inline images pop-in (yellow blob, green idea pill)
  const inlineImg = document.getElementById("inlineImg");
  const ideaPill = document.getElementById("ideaPill");
  if (inlineImg && ideaPill) {
    gsap.to([inlineImg, ideaPill], {
      scale: 1,
      duration: 1,
      ease: "back.out(1.7)",
      delay: 0.6,
      stagger: 0.15,
    });
  }

  // 3. Mini cards float up in the "Below Hero" section
  gsap.from(".col-left", {
    scrollTrigger: {
      trigger: ".below",
      start: "top 80%",
    },
    y: 40,
    opacity: 0,
    duration: 1,
    ease: "power3.out",
  });

  gsap.from(".col-right", {
    scrollTrigger: {
      trigger: ".below",
      start: "top 80%",
    },
    y: 40,
    opacity: 0,
    duration: 1,
    ease: "power3.out",
    delay: 0.2,
  });

  // 4. Center big image parallax & sphere floating
  const bigImage = document.getElementById("bigImage");
  if (bigImage) {
    gsap.from(bigImage, {
      scrollTrigger: {
        trigger: ".below",
        start: "top 80%",
      },
      y: 80,
      opacity: 0,
      duration: 1.2,
      ease: "power3.out",
    });

    // Sub-animation: spheres floating inside big image
    const spheres = document.querySelectorAll(".sphere");
    spheres.forEach((sphere, index) => {
      gsap.to(sphere, {
        y: "random(-20, 20)",
        x: "random(-10, 10)",
        rotation: "random(-15, 15)",
        duration: "random(3, 6)",
        ease: "sine.inOut",
        yoyo: true,
        repeat: -1,
        delay: index * 0.2,
      });
    });
  }

  // 5. Stat number counter animation
  const statNum = document.querySelector(".stat-block .num");
  if (statNum) {
    const target = parseInt(statNum.getAttribute("data-count"), 10) || 120;
    const span = statNum.querySelector("span");

    gsap.to(
      { val: 0 },
      {
        scrollTrigger: {
          trigger: ".stat-block",
          start: "top 90%",
        },
        val: target,
        duration: 2,
        ease: "power2.out",
        onUpdate: function () {
          span.textContent = Math.floor(this.targets()[0].val);
        },
      }
    );
  }

  // 6. Features stagger reveal
  const featureCards = document.querySelectorAll(".feat-card");
  if (featureCards.length > 0) {
    gsap.from(featureCards, {
      scrollTrigger: {
        trigger: ".features",
        start: "top 75%",
      },
      y: 50,
      opacity: 0,
      duration: 0.8,
      ease: "power3.out",
      stagger: 0.15,
    });
  }
});
