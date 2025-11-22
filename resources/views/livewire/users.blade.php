<div class="w-1/2 m-auto my-10">
<div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
  <div class="mx-auto">
    <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-900">Create User</h2>
  </div>

  @if(session('done'))
  <div class="p-4 mb-4 text-sm text-fg-success-strong rounded-base bg-success-soft" role="alert">
  <span class="font-medium text-green-500">{{session('done')}}
</div>
@endif

  <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
    <form wire:submit="newuser"  action="#" method="POST" class="space-y-6">
      <div>
        <label for="name" class="block text-sm/6 font-medium text-gray-900">Name</label>
        <div class="mt-2">
          <input wire:model="name" id="text" type="text" name="name" autocomplete="name" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
          @error('name')  
          <p class="mt-2.5 text-sm text-red-500 text-fg-danger-strong"><span class="font-medium">{{$message}}</p>
          @enderror
        </div>
      </div>
        <div>
        <label for="email" class="block text-sm/6 font-medium text-gray-900">Email</label>
        <div class="mt-2">
          <input wire:model="email" id="email" type="email" name="email" autocomplete="email" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
          @error('email')
           <p class="mt-2.5 text-sm text-red-500 text-fg-danger-strong"><span class="font-medium">{{$message}}</p>
            @enderror
        </div>
      </div>
      <div>
        <div class="flex items-center justify-between">
          <label for="password" class="block text-sm/6 font-medium text-gray-900">Password</label>
        </div>
        <div class="mt-2">
          <input wire:model="password"" id="password" type="password" name="password"  autocomplete="current-password" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
          @error('password')
           <p class="mt-2.5 text-sm text-red-500 text-fg-danger-strong"><span class="font-medium">{{$message}}</p>
            @enderror
        </div>
      </div>

      <div>
        <button wire:click.prevent="newuser" class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
             Create New user</button>
      </div>
    </form>
  </div>
</div>

   <hr class="my-4">
   <ul class="list-disc">
    @foreach ($data as $user)
    <li>{{$user->name}}</li>
    @endforeach
   </ul>
</div>