import Glide from "@glidejs/glide"

class HeroSlider {
  constructor() {
    if (document.querySelector(".hero-slider")) {
      // count how many slides there are
      const dotCount = document.querySelectorAll(".hero-slider__slide").length

      // Generate the HTML for the navigation dots
      let dotHTML = ""
      for (let i = 0; i < dotCount; i++) {
        dotHTML += `<button class="slider__bullet glide__bullet" data-glide-dir="=${i}"></button>`
      }

      // Add the dots HTML to the DOM for the techstack carousel only
      document.querySelector(".techstack-carousel .glide__bullets").insertAdjacentHTML("beforeend", dotHTML)

      // Initialize the techstack carousel with responsive card counts
      var glide = new Glide(".techstack-carousel .glide", {
        type: "carousel",
        perView: 4,
        gap: 30,
        autoplay: 3000,
        breakpoints: {
          1024: { perView: 3 },
          768: { perView: 1 }
        }
      })

      glide.mount()
    }
  }
}

export default HeroSlider
