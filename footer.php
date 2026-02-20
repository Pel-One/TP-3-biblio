  <div id="modalSuppression" class="modal fade" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Suppression de nationalité</h5>
      </div>
      <div class="modal-body">
        <p>Êtes-vous sûr de vouloir supprimer cette nationalité ?</p>
      </div>
      <div class="modal-footer">
        <a href="" class="btn btn-primary" id = "btnSupp">Supprimer</a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
      </div>
    </div>
  </div>
</div>

  <footer class="pt-3 mt-4 text-muted border-top">
    &copy; 2021
  </footer>
      <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
      <script src="https://kit.fontawesome.com/c853f08a25.js" crossorigin="anonymous"></script>
      <script type="text/javascript">
        document.querySelectorAll('a[data-suppression]').forEach(function(el) {
          el.addEventListener('click', function() {
            var lien = this.getAttribute('data-suppression');
            var message = this.getAttribute('data-message');
            var btn = document.getElementById('btnSupp');
            if(btn) btn.setAttribute('href', lien);
            var modalBodyP = document.querySelector('#modalSuppression .modal-body p');
            if(modalBodyP) {
              modalBodyP.textContent = message;
            } else {
              var modalBody = document.querySelector('#modalSuppression .modal-body');
              if(modalBody) modalBody.textContent = message;
            }
          });
        });
      </script>
</body>
</html>
