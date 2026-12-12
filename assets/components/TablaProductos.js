// =========================================================================
// COMPONENTE REACT JS: assets/components/TablaProductos.js
// AUTOR: Gerson Alejandro Gasca Martínez - SENA ADSO (Ficha 3235887)
// DESCRIPCIÓN: Renderiza dinámicamente la tabla Catálogo de Inventario,
//              aplicando alerta visual amarilla cuando el stock es <= 5.
// =========================================================================

function TablaProductos({ productos, onEditar, onEliminar }) {
  // Si aún no hay productos cargados desde MySQL, muestro fila informativa
  if (!productos || productos.length === 0) {
    return React.createElement(
      'div',
      { className: 'white-table-box', style: { borderRadius: '0 0 14px 14px', borderTop: 'none' } },
      React.createElement(
        'table',
        null,
        React.createElement(
          'thead',
          null,
          React.createElement(
            'tr',
            null,
            React.createElement('th', null, 'Código'),
            React.createElement('th', null, 'Producto'),
            React.createElement('th', null, 'Precio'),
            React.createElement('th', null, 'Stock'),
            React.createElement('th', null, 'Acciones')
          )
        ),
        React.createElement(
          'tbody',
          null,
          React.createElement(
            'tr',
            null,
            React.createElement(
              'td',
              { colSpan: 5, style: { textAlign: 'center', color: '#6b7280', padding: '18px' } },
              'No hay productos registrados o conecte mediante http://localhost/...'
            )
          )
        )
      )
    );
  }

  return React.createElement(
    'div',
    { className: 'white-table-box', style: { borderRadius: '0 0 14px 14px', borderTop: 'none' } },
    React.createElement(
      'table',
      null,
      React.createElement(
        'thead',
        null,
        React.createElement(
          'tr',
          null,
          React.createElement('th', null, 'Código'),
          React.createElement('th', null, 'Producto'),
          React.createElement('th', null, 'Precio'),
          React.createElement('th', null, 'Stock'),
          React.createElement('th', null, 'Acciones')
        )
      ),
      React.createElement(
        'tbody',
        null,
        productos.map(function (prod) {
          const stockNum = Number(prod.stock_actual);
          // Regla de negocio RF02 / CP-005: Alerta amarilla cuando stock <= 5
          const esStockBajo = stockNum <= 5;

          return React.createElement(
            'tr',
            { key: prod.id_producto, className: esStockBajo ? 'row-stock-bajo' : '' },
            React.createElement(
              'td',
              null,
              React.createElement('span', { className: 'code-badge' }, prod.codigo_barras)
            ),
            React.createElement('td', { style: { fontWeight: '600' } }, prod.nombre),
            React.createElement('td', null, CosmethAPI.formatCOP(prod.precio_venta)),
            React.createElement(
              'td',
              null,
              esStockBajo
                ? React.createElement('span', { className: 'stock-pill-yellow' }, '⚠️ ' + stockNum + ' un. (Bajo)')
                : React.createElement('span', { className: 'stock-pill-green' }, stockNum + ' un.')
            ),
            React.createElement(
              'td',
              { style: { display: 'flex', gap: '6px' } },
              React.createElement(
                'button',
                {
                  className: 'btn-edit-pink-outline',
                  title: 'Editar producto',
                  onClick: function () { onEditar(prod); }
                },
                '✎'
              ),
              React.createElement(
                'button',
                {
                  className: 'btn-vino',
                  title: 'Eliminar producto',
                  onClick: function () { onEliminar(prod.id_producto); }
                },
                '🗑'
              )
            )
          );
        })
      )
    )
  );
}
