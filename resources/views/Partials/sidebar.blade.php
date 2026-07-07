<aside class="w-64 bg-slate-900 text-white flex flex-col">

    <div class="h-16 flex items-center px-6 border-b border-slate-800">

        <span class="text-xl font-bold">

            {{ config('erp.name') }}

        </span>

    </div>

    <nav class="flex-1 overflow-y-auto py-4">

        @foreach($menus as $menu)

            <div class="px-4 py-2">

                {{ $menu->title }}

            </div>

        @endforeach

    </nav>

</aside>