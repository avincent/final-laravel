@include('partials.header')
    @include('partials.navbar')

    <!-- Main content grows to fill space -->
    <main class="flex-grow mt-6">

        @yield('content')
    </main>

    @include('partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

