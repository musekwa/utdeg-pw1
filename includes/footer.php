    <!-- Footer -->
    <footer>
      <?php
      // PHP String Concatenation and Variables
      $copyright_text = "&copy; " . CURRENT_YEAR . " " . SITE_NAME . ". Todos os direitos reservados.";
      echo "<p>$copyright_text</p>";
      
      // PHP Conditional Statement
      if ($site_version >= 2.0) {
          echo "<p>Projeto PHP - Versão $site_version - Demonstração de Fundamentos</p>";
      } else {
          echo "<p>Projeto de Exemplo - Landing Page</p>";
      }
      
      // Display active users count
      echo "<p>Usuários ativos: " . getActiveUsers() . "</p>";
      ?>
    </footer>
  </body>
</html>
