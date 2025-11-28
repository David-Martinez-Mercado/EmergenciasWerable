    </div>
    
    <script>
        // Función para actualizar datos via AJAX
        function updateDashboardData() {
            fetch('api/dashboard_data.php')
                .then(response => response.json())
                .then(data => {
                    // Actualizar contadores
                    if (document.getElementById('pendingAlertsCount')) {
                        document.getElementById('pendingAlertsCount').textContent = data.pendingAlerts;
                    }
                    if (document.getElementById('availableUnitsCount')) {
                        document.getElementById('availableUnitsCount').textContent = data.availableUnits;
                    }
                })
                .catch(error => console.error('Error:', error));
        }
        
        // Actualizar cada 30 segundos (sin recargar toda la página)
        setInterval(updateDashboardData, 30000);
    </script>
</body>
</html>