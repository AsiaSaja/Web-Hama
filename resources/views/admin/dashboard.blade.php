@extends('admin.layouts.app')

@push('head')
  <!-- Untuk MQTT -->
  <script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>

  <!-- Untuk Map -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
  <style>
      #map { height: 100vh; }
        
      .search-container {
        position: absolute;
        top: 70px;
        right: -9%;
        transform: translateX(-50%);
        z-index: 1000;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        padding: 10px 14px;
        width: 360px;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
      }

      .search-container:hover,
      .search-container:focus-within {
        box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        transform: translateX(-50%) scale(1.02);
      }

      .search-container i {
        color: rgba(125, 179, 96, 1);
        font-size: 18px;
        margin-right: 10px;
      }

      .search-container input {
        border: none;
        outline: none;
        flex: 1;
        font-size: 14px;
        color: #344767;
        background: transparent;
      }

      .search-container input::placeholder {
        color: #adb5bd;
      }

      /* === Dropdown hasil pencarian === */
      .search-results {
        position: absolute;
        top: 115px;
        right: -9%;
        transform: translateX(-50%);
        width: 360px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        max-height: 200px;
        overflow-y: auto;
        display: none;
        z-index: 1001;
      }

      .search-results div {
        padding: 10px 15px;
        cursor: pointer;
        font-size: 14px;
        color: #344767;
        transition: background 0.2s;
      }

      .search-results div:hover {
        background: #f6f9fc;
        color: #5e72e4;
      }

      /* Scrollbar halus */
      .search-results::-webkit-scrollbar {
        width: 6px;
      }
      .search-results::-webkit-scrollbar-thumb {
        background: #cbd5e0;
        border-radius: 8px;
      }

    @media (max-width: 600px) {
      .search-container {
        top: 65px;
        width: 70%;
        height: 6%;
        right: -28%;
      }

      #searchInput {
        font-size: 12px;
        padding: 10px 14px;
      }

      .search-results {
        width: 70%;
        top: 100px;
        right: -28%;
      }
      .search-results div {
        font-size: 12px;
      }
    }

    </style>
@endpush

@section('content')
    <main class="relative h-full max-h-screen transition-all duration-200 ease-in-out xl:ml-68 rounded-xl">
      <!-- Navbar -->
      <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mx-6 transition-all ease-in shadow-none duration-250 rounded-2xl lg:flex-nowrap lg:justify-start" navbar-main navbar-scroll="false">
        <div class="flex items-center justify-between w-full px-4 py-1 mx-auto flex-wrap-inherit">
          <nav>
            <!-- breadcrumb -->
            <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
              <li class="text-sm leading-normal">
                <a class="text-white opacity-50" href="javascript:;">Pages</a>
              </li>
              <li class="text-sm pl-2 capitalize leading-normal text-white before:float-left before:pr-2 before:text-white before:content-['/']" aria-current="page">Dashboard</li>
            </ol>
            <h6 class="mb-0 font-bold text-white capitalize">Dashboard</h6>
          </nav>

          <div class="flex items-center mt-2 grow sm:mt-0 sm:mr-6 md:mr-0 lg:flex lg:basis-auto">
            <div class="flex items-center md:ml-auto md:pr-4">
              <div class="relative flex flex-wrap items-stretch w-full transition-all rounded-lg ease">
                <span class="text-sm ease leading-5.6 absolute z-50 -ml-px flex h-full items-center whitespace-nowrap rounded-lg rounded-tr-none rounded-br-none border border-r-0 border-transparent bg-transparent py-2 px-2.5 text-center font-normal text-slate-500 transition-all">
                  <i class="fas fa-search"></i>
                </span>
                <input type="text" class="pl-9 text-sm focus:shadow-primary-outline ease w-1/100 leading-5.6 relative -ml-px block min-w-0 flex-auto rounded-lg border border-solid border-gray-300 dark:bg-slate-850 dark:text-white bg-white bg-clip-padding py-2 pr-3 text-gray-700 transition-all placeholder:text-gray-500 focus:border-blue-500 focus:outline-none focus:transition-shadow" placeholder="Type here..." />
              </div>
            </div>
            <ul class="flex flex-row justify-end pl-0 mb-0 list-none md-max:w-full">
              <!-- online builder btn  -->
              <!-- <li class="flex items-center">
                <a class="inline-block px-8 py-2 mb-0 mr-4 text-xs font-bold text-center text-blue-500 uppercase align-middle transition-all ease-in bg-transparent border border-blue-500 border-solid rounded-lg shadow-none cursor-pointer leading-pro hover:-translate-y-px active:shadow-xs hover:border-blue-500 active:bg-blue-500 active:hover:text-blue-500 hover:text-blue-500 tracking-tight-rem hover:bg-transparent hover:opacity-75 hover:shadow-none active:text-white active:hover:bg-transparent" target="_blank" href="https://www.creative-tim.com/builder/soft-ui?ref=navbar-dashboard&amp;_ga=2.76518741.1192788655.1647724933-1242940210.1644448053">Online Builder</a>
              </li> -->
              {{-- <li class="flex items-center">
                <a href="./pages/sign-in.html" class="block px-0 py-2 text-sm font-semibold text-white transition-all ease-nav-brand">
                  <i class="fa fa-user sm:mr-1"></i>
                  <span class="hidden sm:inline">Sign In</span>
                </a>
              </li> --}}
              <li class="flex items-center pl-4 xl:hidden">
                <a href="javascript:;" class="block p-0 text-sm text-white transition-all ease-nav-brand" sidenav-trigger>
                  <div class="w-4.5 overflow-hidden">
                    <i class="ease mb-0.75 relative block h-0.5 rounded-sm bg-white transition-all"></i>
                    <i class="ease mb-0.75 relative block h-0.5 rounded-sm bg-white transition-all"></i>
                    <i class="ease relative block h-0.5 rounded-sm bg-white transition-all"></i>
                  </div>
                </a>
              </li>
              <li class="flex items-center px-4">
                <a href="javascript:;" class="p-0 text-sm text-white transition-all ease-nav-brand">
                  <i fixed-plugin-button-nav class="cursor-pointer fa fa-cog"></i>
                  <!-- fixed-plugin-button-nav  -->
                </a>
              </li>

              <!-- notifications -->

              <li class="relative flex items-center pr-2">
                <p class="hidden transform-dropdown-show"></p>
                <a href="javascript:;" class="block p-0 text-sm text-white transition-all ease-nav-brand" dropdown-trigger aria-expanded="false">
                  <i class="cursor-pointer fa fa-bell"></i>
                </a>

                <ul dropdown-menu class="text-sm transform-dropdown before:font-awesome before:leading-default before:duration-350 before:ease lg:shadow-3xl duration-250 min-w-44 before:sm:right-8 before:text-5.5 pointer-events-none absolute right-0 top-0 z-50 origin-top list-none rounded-lg border-0 border-solid border-transparent dark:shadow-dark-xl dark:bg-slate-850 bg-white bg-clip-padding px-2 py-4 text-left text-slate-500 opacity-0 transition-all before:absolute before:right-2 before:left-auto before:top-0 before:z-50 before:inline-block before:font-normal before:text-white before:antialiased before:transition-all before:content-['\f0d8'] sm:-mr-6 lg:absolute lg:right-0 lg:left-auto lg:mt-2 lg:block lg:cursor-pointer">
                  <!-- add show class on dropdown open js -->
                  <li class="relative mb-2">
                    <a class="dark:hover:bg-slate-900 ease py-1.2 clear-both block w-full whitespace-nowrap rounded-lg bg-transparent px-4 duration-300 hover:bg-gray-200 hover:text-slate-700 lg:transition-colors" href="javascript:;">
                      <div class="flex py-1">
                        <div class="my-auto">
                          <img src="{{ asset('assets/img/team-2.jpg') }}" class="inline-flex items-center justify-center mr-4 text-sm text-white h-9 w-9 max-w-none rounded-xl" />
                        </div>
                        <div class="flex flex-col justify-center">
                          <h6 class="mb-1 text-sm font-normal leading-normal dark:text-white"><span class="font-semibold">New message</span> from Laur</h6>
                          <p class="mb-0 text-xs leading-tight text-slate-400 dark:text-white/80">
                            <i class="mr-1 fa fa-clock"></i>
                            13 minutes ago
                          </p>
                        </div>
                      </div>
                    </a>
                  </li>

                  <li class="relative mb-2">
                    <a class="dark:hover:bg-slate-900 ease py-1.2 clear-both block w-full whitespace-nowrap rounded-lg px-4 transition-colors duration-300 hover:bg-gray-200 hover:text-slate-700" href="javascript:;">
                      <div class="flex py-1">
                        <div class="my-auto">
                          <img src="{{ asset('assets/img/small-logos/logo-spotify.svg') }}" class="inline-flex items-center justify-center mr-4 text-sm text-white bg-gradient-to-tl from-zinc-800 to-zinc-700 dark:bg-gradient-to-tl dark:from-slate-750 dark:to-gray-850 h-9 w-9 max-w-none rounded-xl" />
                        </div>
                        <div class="flex flex-col justify-center">
                          <h6 class="mb-1 text-sm font-normal leading-normal dark:text-white"><span class="font-semibold">New album</span> by Travis Scott</h6>
                          <p class="mb-0 text-xs leading-tight text-slate-400 dark:text-white/80">
                            <i class="mr-1 fa fa-clock"></i>
                            1 day
                          </p>
                        </div>
                      </div>
                    </a>
                  </li>

                  <li class="relative">
                    <a class="dark:hover:bg-slate-900 ease py-1.2 clear-both block w-full whitespace-nowrap rounded-lg px-4 transition-colors duration-300 hover:bg-gray-200 hover:text-slate-700" href="javascript:;">
                      <div class="flex py-1">
                        <div class="inline-flex items-center justify-center my-auto mr-4 text-sm text-white transition-all duration-200 ease-nav-brand bg-gradient-to-tl from-slate-600 to-slate-300 h-9 w-9 rounded-xl">
                          <svg width="12px" height="12px" viewBox="0 0 43 36" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <title>credit-card</title>
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                              <g transform="translate(-2169.000000, -745.000000)" fill="#FFFFFF" fill-rule="nonzero">
                                <g transform="translate(1716.000000, 291.000000)">
                                  <g transform="translate(453.000000, 454.000000)">
                                    <path class="color-background" d="M43,10.7482083 L43,3.58333333 C43,1.60354167 41.3964583,0 39.4166667,0 L3.58333333,0 C1.60354167,0 0,1.60354167 0,3.58333333 L0,10.7482083 L43,10.7482083 Z" opacity="0.593633743"></path>
                                    <path class="color-background" d="M0,16.125 L0,32.25 C0,34.2297917 1.60354167,35.8333333 3.58333333,35.8333333 L39.4166667,35.8333333 C41.3964583,35.8333333 43,34.2297917 43,32.25 L43,16.125 L0,16.125 Z M19.7083333,26.875 L7.16666667,26.875 L7.16666667,23.2916667 L19.7083333,23.2916667 L19.7083333,26.875 Z M35.8333333,26.875 L28.6666667,26.875 L28.6666667,23.2916667 L35.8333333,23.2916667 L35.8333333,26.875 Z"></path>
                                  </g>
                                </g>
                              </g>
                            </g>
                          </svg>
                        </div>
                        <div class="flex flex-col justify-center">
                          <h6 class="mb-1 text-sm font-normal leading-normal dark:text-white">Payment successfully completed</h6>
                          <p class="mb-0 text-xs leading-tight text-slate-400 dark:text-white/80">
                            <i class="mr-1 fa fa-clock"></i>
                            2 days
                          </p>
                        </div>
                      </div>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </div>
      </nav>

      <!-- end Navbar -->

      <!-- cards -->
      <div class="w-full px-6 py-6 mx-auto">
        <!-- row 1 -->
        <div class="flex flex-wrap -mx-3">
          <!-- card1 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/5">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Suhu</p>
                      <h5 class="mb-2 font-bold dark:text-white"><div id="messageSuhu">0 °C</div></h5>
                      <p class="text-xs text-gray-500 dark:text-gray-400">Lahan: <span class="font-semibold sensor-lahan">-</span></p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-blue-500 to-violet-500">
                      <i class="fa-solid fa-temperature-high leading-none text-lg relative top-3 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- card2 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/5">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Kelembaban</p>
                      <h5 class="mb-2 font-bold dark:text-white"><div id="messageHumidity">0%</div></h5>
                      <p class="text-xs text-gray-500 dark:text-gray-400">Lahan: <span class="font-semibold sensor-lahan">-</span></p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-red-600 to-orange-600">
                      <i class="fa-solid fa-droplet leading-none text-lg relative top-3 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- card3 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/5">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Curah Hujan</p>
                      <h5 class="mb-2 font-bold dark:text-white"><div id="messageRain">0 mm</div></h5>
                      <p class="text-xs text-gray-500 dark:text-gray-400">Lahan: <span class="font-semibold sensor-lahan">-</span></p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-emerald-500 to-teal-400">
                      <i class="fa-solid fa-cloud-rain leading-none text-lg relative top-3 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- card4 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:w-1/5">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Cahaya</p>
                      <h5 class="mb-2 font-bold dark:text-white"><div id="messageLight">0 lux</div></h5>
                      <p class="text-xs text-gray-500 dark:text-gray-400">Lahan: <span class="font-semibold sensor-lahan">-</span></p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-orange-500 to-yellow-500">
                      <i class="fa-solid fa-sun leading-none text-lg relative top-3 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- card5 -->
          <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:w-1/5">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Baterai</p>
                      <h5 class="mb-2 font-bold dark:text-white"><div id="messageBattery">0%</div></h5>
                      <p class="text-xs text-gray-500 dark:text-gray-400">Lahan: <span class="font-semibold sensor-lahan">-</span></p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-orange-500 to-yellow-500">
                      <i class="fa-solid fa-bolt leading-none text-lg relative top-3 text-white"></i>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="flex flex-wrap mt-6 -mx-3">
          <div class="w-full max-w-full px-3 mt-0 mb-6 lg:flex-none">
            <div class="relative flex flex-col min-w-0 break-words bg-white border-0 border-solid shadow-xl dark:bg-slate-850 dark:shadow-dark-xl dark:bg-gray-950 border-black-125 rounded-2xl bg-clip-border">
              <div class="p-4 pb-0 mb-0 rounded-t-4">
                <div class="flex justify-between">
                  <h6 class="mb-2 dark:text-white">Penyebaran Hama</h6>
                </div>
              </div>
              <div class="overflow-x-auto" style="height: 500px;">
                <div id="map" class='mx-4 p-4 mb-4 rounded-xl' style="height: 480px";></div>

                <div class="search-container">
                  <i class="fa fa-search"></i>
                  <input type="text" id="searchInput" placeholder="Cari lahan...">
                </div>

                <div id="searchResults" class="search-results"></div>

              </div>
            </div>
          </div>
        </div>

        <footer class="pt-4">
          <div class="w-full px-6 mx-auto">
            <div class="flex flex-wrap items-center -mx-3 lg:justify-between">
              <div class="w-full max-w-full px-3 mt-0 mb-6 shrink-0 lg:mb-0 lg:w-1/2 lg:flex-none">
                <div class="text-sm leading-normal text-center text-slate-500 lg:text-left">
                  ©
                  <script>
                    document.write(new Date().getFullYear() + ",");
                  </script>
                  made with <i class="fa fa-heart"></i> by
                  <a href="https://www.creative-tim.com" class="font-semibold text-slate-700 dark:text-white" target="_blank">Creative Tim</a>
                  for a better web.
                </div>
              </div>
              <div class="w-full max-w-full px-3 mt-0 shrink-0 lg:w-1/2 lg:flex-none">
                <ul class="flex flex-wrap justify-center pl-0 mb-0 list-none lg:justify-end">
                  <li class="nav-item">
                    <a href="https://www.creative-tim.com" class="block px-4 pt-0 pb-1 text-sm font-normal transition-colors ease-in-out text-slate-500" target="_blank">Creative Tim</a>
                  </li>
                  <li class="nav-item">
                    <a href="https://www.creative-tim.com/presentation" class="block px-4 pt-0 pb-1 text-sm font-normal transition-colors ease-in-out text-slate-500" target="_blank">About Us</a>
                  </li>
                  <li class="nav-item">
                    <a href="https://creative-tim.com/blog" class="block px-4 pt-0 pb-1 text-sm font-normal transition-colors ease-in-out text-slate-500" target="_blank">Blog</a>
                  </li>
                  <li class="nav-item">
                    <a href="https://www.creative-tim.com/license" class="block px-4 pt-0 pb-1 pr-0 text-sm font-normal transition-colors ease-in-out text-slate-500" target="_blank">License</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </footer>
      </div>
      <!-- end cards -->
    </main>
@endsection

@push('scripts')
  <script>

  const temp = document.getElementById("messageSuhu");
  const humidity = document.getElementById("messageHumidity");
  const rainfall = document.getElementById("messageRain");
  const light = document.getElementById("messageLight");
  const battery = document.getElementById("messageBattery");
  let gps = [-6.499659252431385, 108.21918142227031];

  function waitForEcho(callback, maxWait = 5000) {
    const start = Date.now();
    const timer = setInterval(() => {
        if (window.Echo) {
            clearInterval(timer);
            callback(window.Echo);
        } else if (Date.now() - start > maxWait) {
            clearInterval(timer);
            console.error('Timeout: Echo belum siap setelah 5 detik.');
        }
    }, 100);
  }
  document.addEventListener('DOMContentLoaded', () => {
      waitForEcho((Echo) => {
          console.log('✅ Echo siap:', Echo);

        window.Echo.channel('mqtt-channel').listen('MqttMessageReceived', (e) => {
          console.log(e.message)
          if (e.topic === 'temperature') temp.innerText = e.message;
          if (e.topic === 'humidity') humidity.innerText = e.message;
          if (e.topic === 'alat/data/light') light.innerText = e.message;
          if (e.topic === 'rainfall') rainfall.innerText = e.message;
          if (e.topic === 'alat/data/battery') battery.innerText = e.message;
          if (e.topic === 'alat/data/gps') gps = [e.message];
          console.log('event jalan')
        });
        console.log('selesai Echo')
      });
  });

  </script>
  
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script>
    // Inisialisasi map
    var map = L.map('map').setView([-6.408864, 108.281672], 16);

    // === Data Lahan Dummy (bisa diganti dari API) ===
    const jsonData = {!! $mapResources !!}
    
    const lahanLayerGroup = L.layerGroup().addTo(map);
    const lahanLayers = {};

    // === Tambahkan Polygon Lahan ===
    jsonData.data.forEach(lahan => {
      const coords = lahan.location.coordinates[0].map(c => [c[1], c[0]]);
      const polygon = L.polygon(coords, {
        color: '#dff851ff',
        fillColor: '#dff851ff',
        fillOpacity: 0.3
      }).bindPopup(`<b>${lahan.name}</b><br>${lahan.address}`)
        .addTo(lahanLayerGroup);

      lahanLayers[lahan.name.toLowerCase()] = polygon;
    });

    // Tile 
    L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
      maxZoom: 20,
      subdomains:['mt0','mt1','mt2','mt3']
    }).addTo(map);

    // Marker
    // L.marker([-6.408064, 108.280872]).addTo(map)
    //   .bindPopup('Lahan Polindra')
    //   .openPopup();

    // Legend
    var legend = L.control({position: 'bottomright'});

    legend.onAdd = function (map) {
      var div = L.DomUtil.create('div');
      div.style.background = 'white';
      div.style.padding = '6px';
      div.style.lineHeight = '18px';
      div.style.fontSize = '12px';
      div.style.border = '1px solid #999';

      div.innerHTML += '<b>Legenda</b><br>';
      div.innerHTML += '<div style="background:red;width:12px;height:12px;display:inline-block;margin-right:4px;"></div> Hama<br>';
      div.innerHTML += '<div style="background:yellow;width:12px;height:12px;display:inline-block;margin-right:4px;"></div> Lahan<br>';

      return div;
    };

    legend.addTo(map);

    // === Fungsi Polygon Heatmap Radial ===
    function addHotspotPolygon(map, koordinat, hotspot, jumlah_hama, nama) {
      const svg = document.querySelector('svg');
      if (!svg) return;
      let defs = svg.querySelector('defs');
      if (!defs) {
        defs = document.createElementNS("http://www.w3.org/2000/svg", "defs");
        svg.appendChild(defs);
      }

      const intensity = Math.min(jumlah_hama / 100, 1);
      const gradId = `radgrad-${Math.random().toString(36).substring(2, 9)}`;

      // Definisikan gradasi merah → transparan
      const gradient = document.createElementNS("http://www.w3.org/2000/svg", "radialGradient");
      gradient.setAttribute("id", gradId);
      gradient.setAttribute("cx", "50%");
      gradient.setAttribute("cy", "50%");
      gradient.setAttribute("r", "50%");
      gradient.setAttribute("fx", "50%");
      gradient.setAttribute("fy", "50%");

      const stop1 = document.createElementNS("http://www.w3.org/2000/svg", "stop");
      stop1.setAttribute("offset", "0%");
      stop1.setAttribute("stop-color", "red");
      stop1.setAttribute("stop-opacity", 0.9 * intensity);

      const stop2 = document.createElementNS("http://www.w3.org/2000/svg", "stop");
      stop2.setAttribute("offset", "100%");
      stop2.setAttribute("stop-color", "red");
      stop2.setAttribute("stop-opacity", 0);

      gradient.appendChild(stop1);
      gradient.appendChild(stop2);
      defs.appendChild(gradient);

      // Buat polygon tanpa border
      const polygon = L.polygon(koordinat, {
        color: 'transparent',
        weight: 0,
        fillOpacity: 1
      }).addTo(map);

      const svgPath = polygon._path;
      svgPath.setAttribute("fill", `url(#${gradId})`);

      // Tooltip menampilkan nilai berdasarkan jarak ke pusat
      const tooltip = L.tooltip({
        permanent: false,
        direction: 'top',
        className: 'leaflet-tooltip'
      });

      polygon.on('mousemove', function(e) {
        const dx = e.latlng.lng - hotspot[1];
        const dy = e.latlng.lat - hotspot[0];
        const distance = Math.sqrt(dx * dx + dy * dy);

        const maxRadius = 0.002; // sekitar 100 meter
        let ratio = 1 - Math.min(distance / maxRadius, 1);
        ratio = Math.max(0, ratio);

        const dynamicHama = Math.round(jumlah_hama * ratio);

        tooltip
          .setLatLng(e.latlng)
          .setContent(`<b>${nama}</b><br>Perkiraan hama: ${dynamicHama}`)
          .addTo(map);
      });

      polygon.on('mouseout', () => map.removeLayer(tooltip));
    }

    function surroundingPoints(lat, lon, offset = 0.0003) {
      // offset = jarak sekitar dalam derajat
      const northwest = [lat + offset, lon - offset]; // Barat Laut
      const northeast = [lat + offset, lon + offset]; // Timur Laut
      const southeast = [lat - offset, lon + offset]; // Timur Selatan
      const southwest = [lat - offset, lon - offset]; // Barat Selatan

      return [northwest, northeast, southeast, southwest];
    }
    // === Dua hotspot berdekatan ===
    const data = [
      // {
      //   nama: "Hama Wereng",
      //   jumlah_hama: 90,
      //   hotspot: [-6.408394, 108.279904],
      //   koordinat: [[-6.409887, 108.278166], [-6.409887, 108.281642], [-6.406901, 108.281642], [-6.406901, 108.278166]]
      // },
      {
        nama: "Penggerek Batang",
        jumlah_hama: 80,
        hotspot: gps,
        koordinat: surroundingPoints(-6.499659252431385, 108.21918142227031)
      }
    ];

      // [-6.409387, 108.279166],
      // [-6.408449, 108.282642],
      // [-6.406401, 108.280797]

    map.whenReady(() => {
      data.forEach(area => {
        addHotspotPolygon(map, area.koordinat, area.hotspot, area.jumlah_hama, area.nama);
      });
    });

  // === Search ===
    const input = document.getElementById("searchInput");
    const results = document.getElementById("searchResults");
    const sensorLahan = document.querySelectorAll(".sensor-lahan");

    input.addEventListener("input", () => {
      const query = input.value.toLowerCase().trim();
      results.innerHTML = "";

      if (!query) {
        results.style.display = "none";
        return;
      }

      const matches = jsonData.data.filter(lahan =>
        lahan.name.toLowerCase().includes(query)
      );

      if (matches.length === 0) {
        results.innerHTML = "<div>Tidak ditemukan</div>";
      } else {
        matches.forEach(match => {
          const div = document.createElement("div");
          div.textContent = match.name;
          div.onclick = () => {
            const polygon = lahanLayers[match.name.toLowerCase()];
            if (polygon) {
              map.fitBounds(polygon.getBounds());
              polygon.openPopup();
            }
            results.style.display = "none";
            input.value = match.name;
            sensorLahan.forEach(lahan => {
              lahan.textContent = match.name;
            });
          };
          results.appendChild(div);
        });
      }
      results.style.display = "block";
    });

    document.addEventListener("click", (e) => {
      if (!e.target.closest(".search-container")) {
        results.style.display = "none";
      }
    });
    </script>


@endpush