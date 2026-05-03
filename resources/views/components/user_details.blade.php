   @php
       $statusClasses = [
           'active' => 'bg-green-700/90',
           'inactive' => 'bg-gray-600/90',
           'suspended' => 'bg-red-700/90',
           'banned' => 'bg-yellow-600/90',
       ];
   @endphp

   {{-- @dd($user) --}}

   @extends('app')

   @section('title', 'Dashboard')

   @section('content')
       <div class="go-back mt-6">

           <a href="{{ route('admin.dashboard') }}"
               class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
               <i class="fa-solid fa-arrow-left"></i>
           </a>
       </div>

       <section class="min-h-screen flex flex-col p-10 bg-linear-to-r from-blue-400 via-blue-300 to-blue-700">

           <h1 class="text-3xl font-semibold tracking-wide mb-6 ">
               {{ $user->profile->first_name  . ' ' .$user->profile->last_name  }}
           </h1>

           <div class="bg-white/10 backdrop-blur-lg shadow-2xl rounded-xl overflow-hidden">


             
               <div class="p-6 space-y-4">

                   <div class="flex items-center space-x-4">
                       <img src="{{ asset('storage/' . $user->profile->profile_picture) }}" alt="Profile Picture"
                           class="w-20 h-20 rounded-full object-cover">
                       <div>
                           <h2 class="text-2xl font-bold">{{ $user->phone }}</h2>
                           <p class="text-gray-700">{{ $user->email }}</p>
                       </div>

                       <span
                           class="ml-auto px-3 py-1 rounded-full text-sm font-medium text-white {{ $statusClasses[$user->status] ?? 'bg-gray-600/90' }}">
                           {{ ucfirst($user->status) }}
                       </span>
                   </div>

                   <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                       <div>
                           <h3 class="text-lg font-semibold">Full Name</h3>
                           <p class="text-gray-700">
                               {{ $user->profile->first_name . ' ' . $user->profile->last_name }}
                           </p>
                       </div>

                       <div>
                           <h3 class="text-lg font-semibold">Date of Birth</h3>
                           <p class="text-gray-700">
                               {{ $user->profile->date_of_birth }}
                           </p>
                       </div>

                       <div>
                           <h3 class="text-lg font-semibold">Role</h3>
                           <p class="text-gray-700">{{ ucfirst($user->role) }}</p>
                       </div>

                       <div>
                           <h3 class="text-lg font-semibold">Created At</h3>
                           <p class="text-gray-700">{{ $user->created_at->format('F j, Y, g:i a') }}</p>
                       </div>

                       <div>
                           <h3 class="text-lg font-semibold">Updated At</h3>
                           <p class="text-gray-700">{{ $user->updated_at->format('F j, Y, g:i a') }}</p>
                       </div>

                   </div>

                   <div class="buttons">
                       <button class="px-4 py-2 bg-green-700/90 text-white rounded-lg hover:bg-green-800 transition cursor-pointer">
                           <i class="fa-solid fa-user-check"></i> Activate
                          </button>
                          <button class="px-4 py-2 bg-gray-600/90 text-white rounded-lg hover:bg-gray-700 transition cursor-pointer">
                            <i class="fa-solid fa-user-slash"></i> In Activate
                            </button>
                          <button class="px-4 py-2 bg-red-700/90 text-white rounded-lg hover:bg-red-800 transition cursor-pointer">
                            <i class="fa-solid fa-user-slash"></i> Suspended
                            </button>
                          <button class="px-4 py-2 bg-yellow-600/90 text-white rounded-lg hover:bg-yellow-700 transition cursor-pointer">
                            <i class="fa-solid fa-user-slash"></i> Banned
                            </button>

                   </div>
               </div>
       </section>

   @endsection
   z
