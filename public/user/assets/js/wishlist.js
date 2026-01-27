document.addEventListener('DOMContentLoaded', function () {
    // Get CSRF token from meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    if (!csrfToken) {
        console.error('CSRF token not found. Make sure <meta name="csrf-token" content="{{ csrf_token() }}"> is in your layout.');
        return;
    }

    // Handle wishlist toggle
    document.querySelectorAll('.wishlist-toggle').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const bookId = this.getAttribute('data-id');
            const action = this.getAttribute('data-action');
            const icon = this.querySelector('i');

            let url, method;
            if (action === 'add') {
                url = `/wishlist/add/${bookId}`;
                method = 'POST';
            } else {
                url = `/wishlist/remove/${bookId}`;
                method = 'DELETE';
            }

            fetch(url, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Toggle icon and action
                    if (action === 'add') {
                        icon.className = 'fas fa-heart';
                        this.setAttribute('data-action', 'remove');
                        this.classList.add('text-danger');
                    } else {
                        icon.className = 'far fa-heart';
                        this.setAttribute('data-action', 'add');
                        this.classList.remove('text-danger');
                    }
                }
            })
            .catch(error => {
                console.error('Wishlist error:', error);
            });
        });
    });
});