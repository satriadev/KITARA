---
description: Anti-slop UI guidelines for KITARA front-end work when no Figma design is provided
---

# Anti-Slop Front-End Guidelines (KITARA)

Saat membangun atau merapikan antarmuka (Blade, Tailwind CSS, komponen UI) tanpa desain Figma, **baca dan terapkan** skill [unslop-design](file:///home/satriadev/home/KITARA/.agents/skills/unslop-design/SKILL.md) sebelum menulis markup atau gaya.

## Prinsip wajib untuk KITARA

- **Ikuti sistem yang sudah ada.** Gunakan token warna, permukaan, garis batas, dan tipografi dari proyek ini (`bg-surface`, `bg-surface-alt`, `text-ink`, `text-ink-muted`, `border-line`, `brand`, `brand-soft`, `accent`, font Atkinson Hyperlegible). Jangan menambahkan palet acak.
- **Chrome tenang, satu aksen.** Hindari gradien antar-warna, teks gradien, glow, bayangan berwarna, blob dekoratif, dan badge ramai (`PRO`, `New ✨`, dll.). Kedalaman dibuat lewat langkah permukaan dan border tipis.
- **Spasi konsisten (skala 4px).** Samakan tinggi baris, padding kartu, dan jarak antar-elemen yang sejenis. Gunakan nilai skala Tailwind standar; hindari nilai arbitrer seperti `mt-[13px]` atau `py-[11px]`.
- **Ikon konsisten, tanpa emoji.** Pakai `blade-heroicons` yang sudah disetujui dalam satu ukuran dan ketebalan konsisten. Jangan gunakan emoji sebagai ikon atau dekorasi label.
- **Tipografi & copy Indonesia yang rapi.** Gunakan sentence case (tanpa label huruf kapital penuh dengan tracking lebar), hierarki dari ukuran dan warna (bukan bobot ekstrem), `tabular-nums` untuk angka, tanpa tanda seru berlebihan, dan tanpa kata hiperbola (*seamless*, *supercharge*, *revolusioner*, *AI-powered*).
- **Komponen & aksesibilitas tetap terjaga.** Tetap patuhi batas `AGENTS.md`: tanpa `@php`, tanpa `style="..."`, tanpa event inline, HTML semantik, satu `h1`, fokus terlihat, kontras WCAG minimal 4.5:1, dan panjang file Blade ≤ 150 baris.
- **Gerakan seperlunya.** Hindari `animate-pulse`/`animate-ping` pada elemen yang bukan status langsung, `transition-all`, atau `hover:scale` berlebihan pada kartu. Gunakan transisi warna/permukaan singkat yang tenang.
- **Jangan mengarang data atau klaim.** Gunakan data realistis dari seeder/database; jangan membuat angka testimoni atau klaim fiktif.
