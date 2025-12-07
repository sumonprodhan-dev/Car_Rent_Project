<!DOCTYPE html>
<html lang="en">

{{-- @include('layouts.pertials.head') --}}
@include('layouts.pertials.head')

<body class="bg-sec-400">

    {{-- ------------------------ Header -------------------------- --}}
    @include('layouts.pertials.header')

    {{-- ----------------------- Main  ---------------------- --}}
    <main>
        @yield('content')
    </main>

    {{-- ---------------- Footer  ----------------- --}}
    @include('layouts.pertials.footer')


</body>
<script>
    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>
@include('flatpickr::components.script')

</html>
