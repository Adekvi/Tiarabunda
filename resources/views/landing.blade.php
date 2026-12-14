<x-landing.layout.app bundle="home" page="home" :ssr="true">
    <x-landing.layout.topbar />
    <x-landing.layout.navbar />
    <main id="main">

        <x-landing.section.hero :data="$home['hero'] ?? []" />

        <x-landing.section.berita :items="$home['berita'] ?? []" />

        <x-landing.section.lokasi :items="$home['lokasi'] ?? null" />

        <x-landing.section.testi :items="$home['testimoni'] ?? null" />

        <x-landing.section.mitra />

        <x-landing.section.faq :items="$home['faq'] ?? []" />

        <x-landing.section.cta />
    </main>
    <x-landing.layout.footer />
</x-landing.layout.app>
