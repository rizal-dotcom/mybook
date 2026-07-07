<nav class="bg-white shadow h-16 flex items-center justify-between px-6">

    <div>

        <h1 class="text-xl font-semibold">

            My Book ERP

        </h1>

    </div>

    <div class="flex items-center gap-5">

        <button>

            🔔

        </button>

        <div>

            {{ Auth::user()->name }}

        </div>

    </div>

</nav>