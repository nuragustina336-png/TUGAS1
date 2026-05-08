<style>
.accordion-button {
    background-color: #e46cef !important;
    color: white !important;
}
.accordion-button:not(.collapsed) {
    background-color: #e46cef !important;
    color: white !important;
}
.accordion-button::after {
    filter: brightness(0) invert(1);
}
</style>

<div class="accordion" id="accordionExample">

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#hobby">
        <i class="bi bi-controller me-2"></i> Hobby
      </button>
    </h2>
    <div id="hobby" class="accordion-collapse collapse show">
      <div class="accordion-body">
        <ul class="list-group list-group-flush">
          <li class="list-group-item">
           <i class="bi bi-music-note-beamed text-primary me-2"></i>
            <strong>Memainkan Alat Music</strong><br>
          </li>
          <li class="list-group-item">
            <i class="bi bi-mic text-success me-2"></i>
            <strong>Menyanyi</strong><br>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#makanan">
        <i class="bi bi-egg-fried me-2"></i> Favorite Food
      </button>
    </h2>
    <div id="makanan" class="accordion-collapse collapse">
      <div class="accordion-body">
        <ul class="list-group list-group-flush">
          <li class="list-group-item">
            <i class="bi bi-cup-hot text-warning me-2"></i>
            <strong>Mie Ayam</strong><br>
          </li>
          <li class="list-group-item">
            <i class="bi bi-cup-hot text-warning me-2"></i>
            <strong>Bakso</strong><br>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#organisasi">
        <i class="bi bi-people me-2"></i> Pengalaman Organisasi
      </button>
    </h2>
    <div id="organisasi" class="accordion-collapse collapse">
      <div class="accordion-body">
        <ul class="list-group list-group-flush">
          <li class="list-group-item">
            <i class="bi bi-patch-check text-success me-2"></i>
            <strong>Pramuka (2022-2025)</strong><br>
          </li>
          <li class="list-group-item">
            <i class="bi bi-shield text-primary me-2"></i>
            <strong>DKR (2024-Sekarang)</strong><br>
          </li>
          <li class="list-group-item">
            <i class="bi bi-person-arms-up text-danger me-2"></i>
            <strong>Pencak Silat (2023-Sekarang)</strong><br>
          </li>
        </ul>
      </div>
    </div>
  </div>

</div>