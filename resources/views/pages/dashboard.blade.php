   @php
       $statusClasses = [
           'active' => 'bg-green-700/90',
           'inactive' => 'bg-gray-600/90',
           'suspended' => 'bg-red-700/90',
           'banned' => 'bg-yellow-600/90',
       ];
   @endphp


   @extends('app')

   @section('title', 'Dashboard')

   @section('content')

       <section class="min-h-screen flex flex-col p-10 bg-linear-to-r from-blue-400 via-blue-300 to-blue-700">

           <h1 class="text-3xl font-semibold tracking-wide mb-6 ">Dashboard</h1>

           <div class="bg-white/10 backdrop-blur-lg shadow-2xl rounded-xl overflow-hidden">

               {{-- Table --}}
               <table class="min-w-full divide-y divide-white/30">
                   <thead class="bg-white/20">
                       <tr>
                           <th class="px-6 py-3 text-left  font-semibold">Phone</th>
                           <th class="px-6 py-3 text-left  font-semibold">Email</th>
                           <th class="px-6 py-3 text-left  font-semibold">Role</th>
                           <th class="px-6 py-3 text-left  font-semibold">Status</th>
                       </tr>
                   </thead>
                   <tbody class="divide-y divide-white/20">
                       @forelse ($users as $user)
                           <tr class="hover:bg-white/20 transition-all duration-200 cursor-pointer" onclick=" window.location='{{ route('admin.user_details', $user->id) }}'">
                               <td class="px-6 py-3 ">{{ $user->phone }}</td>
                               <td class="px-6 py-3 ">{{ $user->email }}</td>
                               <td class="px-6 py-3  capitalize">{{ $user->role }}</td>
                               <td class="px-6 py-3">
                                   <span
                                       class="px-3 py-1 rounded  text-center
                                {{ $statusClasses[$user->status] ?? 'bg-gray-500/90' }}">
                                       {{ ucfirst($user->status) }}
                                   </span>
                               </td>
                           </tr>
                       @empty
                           <tr>
                               <td colspan="4" class="text-center py-6 ">No users found.</td>
                           </tr>
                       @endforelse
                   </tbody>
               </table>

           </div>
       </section>

   @endsection
z
