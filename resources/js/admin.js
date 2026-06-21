// Admin CMS entry. Livewire 4 ships its own Alpine instance, so we DO NOT
// import Alpine here (avoids "multiple instances of Alpine" conflict).
// Register extra Alpine plugins onto Livewire's Alpine via the hook below.

import intersect from '@alpinejs/intersect';
import 'trix';
import 'trix/dist/trix.css';

document.addEventListener('livewire:init', () => {
    window.Alpine.plugin(intersect);
});

// Cegah Trix menyisipkan file attachment (kita pakai upload terpisah + sanitasi).
document.addEventListener('trix-file-accept', (e) => e.preventDefault());
