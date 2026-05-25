  <!-- Bootstrap bundle JS -->
  <script src="{{asset('assets/backend')}}/assets/js/bootstrap.bundle.min.js"></script>
  <!--plugins-->
  <script src="{{asset('assets/backend')}}/assets/js/jquery.min.js"></script>
  <script src="{{asset('assets/backend')}}/assets/plugins/simplebar/js/simplebar.min.js"></script>
  <script src="{{asset('assets/backend')}}/assets/plugins/metismenu/js/metisMenu.min.js"></script>
  <script src="{{asset('assets/backend')}}/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
  <script src="{{asset('assets/backend')}}/assets/js/pace.min.js"></script>
  <!--app-->
  <script src="{{asset('assets/backend')}}/assets/js/app.js"></script>

  {{-- Flatpickr --}}
  <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13"></script>
  {{-- Tom Select --}}
  <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
  {{-- SweetAlert2 --}}
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  {{-- Application JS: SweetAlert confirmations + plugin auto-init --}}
  <script src="{{ asset('assets/backend/assets/js/jewelry-app.js') }}"></script>

  @stack('scripts')
  @livewireScripts
  @flasher_render
