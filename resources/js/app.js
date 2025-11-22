import './bootstrap';
import { createIcons, icons } from 'lucide';

createIcons({ icons });

// Re-run createIcons when DOM updates (if needed for dynamic content, though Alpine handles most)
document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
});
