<div>
    <section
        class="flex flex-col items-center bg-cover bg-center my-20 lg:my-40 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] overflow-hidden {{ $class }}"
        style="background-image: url('{{ asset($backgroundImage) }}');">
        <h2 class="text-4xl md:text-8xl mt-auto ml-3 md:ml-20 lg:ml-32 -mb-2 font-bold z-20 {{ $titleClasess }}">
            {{ $title }}
        </h2>

        {{ $slot }}
    </section>
</div>
