import Alpine from 'alpinejs'
import { createIcons, icons } from 'lucide';

globalThis.Alpine = Alpine
globalThis.lucide = { createIcons, icons }

Alpine.start()

createIcons({ icons });
