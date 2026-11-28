  </main>

  <footer class="rodape-feira py-3">
    <div class="container text-center small text-muted">
      <div><strong>FATEC Ilha Solteira</strong> — DSM (1º Semestre) • Desenvolvimento Web I — Prof. Me. Marcos Antonio Estremote</div>
      <div>Desenvolvido por: Claudio Marcelo de Souza Inhã e Victor Pena Maiolino</div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/mascaras.js"></script>
  <script src="js/validacao.js"></script>
  <?php if (!empty($scriptsExtras) && is_array($scriptsExtras)) { ?>
    <?php foreach ($scriptsExtras as $scriptPath) { ?>
      <script src="<?= htmlspecialchars($scriptPath); ?>"></script>
    <?php } ?>
  <?php } ?>
</body>
</html>
