import { animate, inView, stagger, hover } from 'motion';
import { prefersReducedMotion } from './lenis.js';

export function initMotionCards() {
  if (prefersReducedMotion()) {
    return;
  }

  const groups = document.querySelectorAll('[data-card-grid]');
  groups.forEach((grid) => {
    const cards = Array.from(grid.querySelectorAll('[data-card-reveal]'));
    if (!cards.length) return;

    cards.forEach((card) => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(16px)';
    });

    inView(
      grid,
      () => {
        animate(
          cards,
          { opacity: [0, 1], y: [16, 0] },
          {
            duration: 0.45,
            delay: stagger(0.05),
            ease: [0.22, 1, 0.36, 1],
          }
        );
      },
      { amount: 0.08 }
    );
  });

  const hoverCards = document.querySelectorAll('[data-card-hover]');
  hoverCards.forEach((el) => {
    hover(el, () => {
      animate(el, { y: -3, scale: 1.01 }, { duration: 0.2, ease: 'easeOut' });
      return () => {
        animate(el, { y: 0, scale: 1 }, { duration: 0.2, ease: 'easeOut' });
      };
    });
  });
}
