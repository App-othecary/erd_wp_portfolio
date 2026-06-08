import Glide from "@glidejs/glide";

class HeroSlider {
  constructor() {
    if (document.querySelector(".hero-slider")) {
      // count how many hero slides there are
      const dotCount = document.querySelectorAll(".hero-slider__slide").length;

      // Generate the HTML for the navigation dots
      let dotHTML = "";
      for (let i = 0; i < dotCount; i++) {
        dotHTML += `<button class="slider__bullet glide__bullet" data-glide-dir="=${i}"></button>`;
      }

      // Add the dots HTML to the DOM for the hero slider
      document
        .querySelector(".hero-slider .glide__bullets")
        .insertAdjacentHTML("beforeend", dotHTML);

      // Initialize the hero slider
      var glide = new Glide(".hero-slider .glide", {
        type: "carousel",
        perView: 1,
        gap: 30,
        autoplay: 2000,
      });

      glide.mount();
    }

    if (document.querySelector(".techstack-carousel")) {
      // count how many techstack slides there are
      const techstackDotCount = document.querySelectorAll(
        ".techstack-card-slide",
      ).length;

      // Generate the HTML for the navigation dots
      let techstackDotHTML = "";
      for (let i = 0; i < techstackDotCount; i++) {
        techstackDotHTML += `<button class="slider__bullet glide__bullet" data-glide-dir="=${i}"></button>`;
      }

      // Add the dots HTML to the DOM for the techstack carousel
      document
        .querySelector(".techstack-carousel .glide__bullets")
        .insertAdjacentHTML("beforeend", techstackDotHTML);

      // Initialize the techstack carousel with responsive card counts
      var techstackGlide = new Glide(".techstack-carousel .glide", {
        type: "carousel",
        perView: 6,
        gap: 30,
        autoplay: 2000,
        breakpoints: {
          1024: { perView: 3 },
          768: { perView: 1 },
        },
      });

      techstackGlide.mount();
    }

    if (document.querySelector(".projects-carousel")) {
      // count how many project slides there are
      const projectsDotCount = document.querySelectorAll(
        ".project-card-slide",
      ).length;

      // Generate the HTML for the navigation dots
      let projectsDotHTML = "";
      for (let i = 0; i < projectsDotCount; i++) {
        projectsDotHTML += `<button class="slider__bullet glide__bullet" data-glide-dir="=${i}"></button>`;
      }

      // Add the dots HTML to the DOM for the projects carousel
      document
        .querySelector(".projects-carousel .glide__bullets")
        .insertAdjacentHTML("beforeend", projectsDotHTML);

      // Initialize the projects carousel with responsive card counts
      var projectsGlide = new Glide(".projects-carousel .glide", {
        type: "carousel",
        perView: 3,
        gap: 30,
        autoplay: 3000,
        breakpoints: {
          1024: { perView: 2 },
          768: { perView: 1 },
        },
      });

      projectsGlide.mount();
    }
  }
}

export default HeroSlider;
