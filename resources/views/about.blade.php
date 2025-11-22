<x-app-layout meta-title="Kacper Celak - About me" meta-description="Strona z informacjami o autorze bloga - Kacper Celak">
    <section class="w-full flex flex-col items-center px-3">

        <article class="w-full flex flex-col shadow my-4">
            <!-- Article Image -->
            <a href="#" class="hover:opacity-75">
                <img src="{{ $widget->getImage() }}" alt="about-us photo">
            </a>
            <div class="bg-white flex flex-col justify-start p-6">
                <h1 class="text-3xl font-bold hover:text-gray-700 pb-4">{{$widget->title}}</h1>

                <div>
                    {!! $widget->content !!}
                </div>
            </div>
        </article>
    </section>

</x-app-layout>