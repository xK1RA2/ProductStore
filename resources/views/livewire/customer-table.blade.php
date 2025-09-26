<div>
    <!-- Your PowerGrid table -->
    <livewire:powergrid  />

   
 <div id="myModal" class="hidden fixed inset-0 bg-gray-800 bg-opacity-75 flex justify-center items-center">
  <div class="bg-white p-4 rounded">
    <!-- Modal content -->
    <button onclick="document.getElementById('myModal').classList.add('hidden')">Close</button>
  </div>
</div>

<script>
    window.addEventListener('openModal', event => {
   
        $('#yourModalId').modal('show');
    });
</script>



</div>
