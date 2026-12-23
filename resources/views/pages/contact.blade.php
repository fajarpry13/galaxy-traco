@extends('layouts.page')

@section('title', $seoContent['title'] ?? '')

@section('description', $seoContent['description'] ?? '')

@section('content')

@include('main.contact')
<section class="bg-[#cfcfce]">

<section class="grid grid-cols-1 md:grid-cols-12 mx-auto px-8 py-10 w-full container">
    <div class="flex flex-col order-2 md:order-1 md:col-span-3">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.6458385966257!2d106.70855347573097!3d-6.1781402605396245!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f93183fe84f3%3A0xd1ec59e4568df10b!2sGalaxy%20Traco!5e0!3m2!1sid!2sid!4v1793772806891!5m2!1sid!2sid"
      class="flex-1 border-0 w-full min-h-64"
      allowfullscreen=""
      loading="lazy"
      referrerpolicy="strict-origin-when-cross-origin"></iframe>
      <div class="flex flex-col bg-[#082f22] mx-auto p-6 md:p-10 w-full text-white">
        <div class="mb-4 font-bold text-xl md:text-3xl">
          {{__('messages.our_office')}}
        </div>
        <div class="flex flex-row py-4">
            @svg('heroicon-o-map-pin','size-8 shrink-0')
            <div class="pl-4">
              {{__('messages.address')}}
            </div>
        </div>
        <div class="flex flex-row py-4">
            @svg('heroicon-o-phone','size-8')
            <div class="pl-4">
              (+62) 21 - 2168 - 6688
            </div>
        </div>
        <div class="flex flex-row py-4">
            @svg('heroicon-o-envelope','size-8')
            <div class="pl-4">
              office@galaxytraco.com
            </div>
        </div>
        <div class="flex flex-row py-4">
            @svg('heroicon-o-clock','size-8')
            <div class="pl-4">
              {{__('messages.time_work')}}<br>
              {{__('messages.time_work_full')}}
            </div>
        </div>
      </div>
    </div>
    <div class="order-1 md:order-2 col-span-9 bg-white px-12 py-6">
      <form action="{{route('contact.store')}}" method="POST" class="flex flex-col h-full">
        @csrf
        <h1 class="mb-4 font-bold text-dark text-primary text-xl md:text-2xl 2xl:text-3xl">
           {{__('messages.contact_us')}}
        </h1>
          @if (session('success'))
    <div class="mb-4 rounded bg-green-100 px-4 py-3 text-green-800">{{ session('success') }}</div>
  @endif

  @if ($errors->any())
    <div class="mb-4 rounded bg-red-100 px-4 py-3 text-red-800">{{ $errors->first() }}</div>
  @endif

         <div class="mb-4">
                    <label for="name" class="block mb-2 text-dark">{{__('messages.name')}}</label>
                    <input type="text" name="name" id="name" required class="px-3 py-2 border rounded focus:outline-none focus:ring w-full" required>
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block mb-2 text-dark">{{__('messages.email')}}</label>
                    <input type="email" name="email" id="email" required class="px-3 py-2 border rounded focus:outline-none focus:ring w-full" required>
                </div>

                <!-- Phone -->
                <div class="mb-4">
                    <label for="phone" class="block mb-2 text-dark">{{__('messages.telephone')}}</label>
                    <input type="text" name="phone" id="phone" required class="px-3 py-2 border rounded focus:outline-none focus:ring w-full" required>
                </div>

                {{-- Office --}}
                <div class="mb-4">
                    <label for="office" class="block mb-2 text-dark">{{__('messages.company')}}</label>
                    <input type="text" name="office" id="office" required class="px-3 py-2 border rounded focus:outline-none focus:ring w-full" required>
                </div>

                <!-- Pesan -->
                <div class="flex flex-col flex-1 mb-4">
                    <label for="message" class="block mb-2 text-dark">{{__('messages.message')}}</label>
                    <textarea name="message" id="message" rows="5" required class="px-3 py-2 border rounded focus:outline-none focus:ring w-full" required></textarea>
                </div>
                <button type="submit"
                class="place-self-end grid bg-[#bf021d] bg-dark hover:bg-red-900 px-6 py-2 rounded-lg text-white uppercase transition duration-300 cursor-pointer">
                {{__('messages.submit')}}</button>
      </form>
    </div>
</section>

<section class="flex flex-col justify-center items-center gap-8 mx-auto py-4 text-xl">
  {{-- <div class="flex flex-row gap-4">
  <span class="text-black">Contact us today for a</span>
  <span class="text-red-600">Free Consultation</span>
  <span class="text-black">and hassle-free shipping solutions.</span>
</div> --}}
<div class="px-8 md:px-0 font-bold text-xl md:text-2xl 2xl:text-3xl"
     x-data="{ shown: false }"
     :class="shown ? 'opacity-100 duration-200 delay-200' : 'opacity-0 duration-200 delay-200'"
     x-intersect:enter.half="shown = true"
     x-intersect:leave.half="shown = false">
     {{__('messages.contact_us_today')}} <span class="text-red-600">{{__('messages.free_consultation')}}</span>
    {{__('messages.and_hassle')}}</div>

<div class="flex flex-row px-8 py-10 w-full h-auto container">
    <div class="flex md:flex-row flex-col justify-evenly items-center gap-8 bg-white mx-auto px-8 py-10 container">
    <div class="flex flex-col items-center">
        @svg('heroicon-s-phone','size-10')
        <p class="mt-4 font-bold text-black text-lg md:text-2xl text-center">
          (+62) <br> 21 - 2168 - 6688
        </p>
    </div>
    <div class="flex flex-col items-center">
        @svg('gmdi-whatsapp','size-10')
        <p class="mt-4 font-bold text-black text-lg md:text-2xl text-center">
          (+62) <br> 857 - 1757 - 7543
        </p>
    </div>
    <div class="flex flex-col items-center">
        @svg('gmdi-whatsapp','size-10')
        <p class="mt-4 font-bold text-black text-lg md:text-2xl text-center">
          (+62) <br> 858 - 8029 - 2186
        </p>
    </div>
    <div class="flex flex-col items-center">
        @svg('gmdi-whatsapp','size-10')
        <p class="mt-4 font-bold text-black text-lg md:text-2xl text-center">
          (+62) <br> 877 - 2178 - 6251
        </p>
    </div>
    </div>
</div>
</section>
</section>



@endsection

