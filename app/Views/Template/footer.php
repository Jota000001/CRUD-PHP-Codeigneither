    </div>

    <script>
        function abrirModal() { 
            document.getElementById('modalProducto').style.display = 'block';
        }
        
        function cerrarModal() { 
            document.getElementById('modalProducto').style.display = 'none';
        }
        
        function confirmarVenta(nombre, stockActual) {
            if (stockActual < 1) {
                alert(`❌ No hay suficiente stock de "${nombre}". Stock actual: ${stockActual}`);
                return false;
            }
            return confirm(`¿Vender 1 unidad de "${nombre}"?\nStock actual: ${stockActual} unidades`);
        }
        
        function confirmarEliminacion(nombre) {
            return confirm(`⚠️ ¿Eliminar "${nombre}" permanentemente?`);
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('modalProducto');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>