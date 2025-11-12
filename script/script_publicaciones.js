function reaccionar(tipo, id) {
      fetch('reaccionar.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `tipo=${tipo}&id=${id}`
      })
      .then(response => {
        if (response.ok) {
          location.reload();
        } else {
          alert("Error al registrar la reacción.");
        }
      });
    }