import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import { prefersReducedMotion } from './lenis.js';

gsap.registerPlugin(ScrollTrigger, SplitText);

export function initGsapAnimations() {
  if (prefersReducedMotion()) {
    return;
  }

  const headings = document.querySelectorAll('[data-word-reveal]');
  headings.forEach((heading) => {
    const split = new SplitText(heading, {
      type: 'words',
      wordsClass: 'fresh-word-inner',
    });

    // Wrap each word in an overflow-hidden mask for clean vertical reveal.
    split.words.forEach((word) => {
      const mask = document.createElement('span');
      mask.className = 'fresh-word-mask';
      word.parentNode.insertBefore(mask, word);
      mask.appendChild(word);
    });

    const isHero = heading.hasAttribute('data-hero-reveal');

    if (isHero) {
      gsap.from(split.words, {
        yPercent: 110,
        opacity: 0,
        duration: 0.75,
        stagger: 0.05,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
      });
    } else {
      gsap.from(split.words, {
        yPercent: 110,
        opacity: 0,
        duration: 0.65,
        stagger: 0.04,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: heading,
          start: 'top 85%',
          once: true,
        },
      });
    }
  });

  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(() => {
      ScrollTrigger.refresh();
    });
  }
}
