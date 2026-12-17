@props(['action'])

<form action="{{ $action }}" method="POST" class="inline-form"
      onsubmit="return confirm('Are you sure you want to delete this record?')">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="rounded-md bg-red-600 px-4 py-2 text-white hover:bg-red-700 cursor-pointer">
        Delete
    </button>

</form>