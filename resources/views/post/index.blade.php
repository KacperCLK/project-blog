<x-app-layout :meta-title="'Kacper Celak Blog - Post by category: ' . $category->title" meta-description="By category description">
    <section class="w-full md:w-2/3 flex flex-col items-center px-3">
        @foreach ($posts as $post)
            <x-post-item :post="$post" />
        @endforeach

        {{$posts->onEachSide(1)->links()}}
    </section>

    <x-sidebar />
</x-app-layout>