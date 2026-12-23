<div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-[70] flex items-center justify-center bg-ink/95 p-4" @keydown.escape.window="close()" @keydown.arrow-right.window="open && next()" @keydown.arrow-left.window="open && prev()" @click.self="close()" @touchstart.passive="touchStart($event)" @touchend.passive="touchEnd($event)">
    <button type="button" @click="close()" class="absolute right-5 top-5 grid h-12 w-12 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Cerrar"><x-icon name="x" /></button>
    <button type="button" @click="prev()" class="absolute left-4 grid h-12 w-12 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Anterior"><x-icon name="chevron-left" /></button>
    <img :src="images[index]" alt="" class="max-h-[85vh] max-w-full rounded-2xl object-contain shadow-2xl">
    <button type="button" @click="next()" class="absolute right-4 grid h-12 w-12 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Siguiente"><x-icon name="chevron-right" /></button>
    <p class="absolute bottom-6 text-sm text-white/70" x-text="(index + 1) + ' / ' + images.length"></p>
</div>
