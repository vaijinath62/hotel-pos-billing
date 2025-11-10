    
        <!-- [ Main Content ] end -->
    </div>
</div>
    <!-- Required Js -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?php echo base_url('assets/js/vendor-all.min.js');?>"></script>
    <script src="<?php echo base_url('assets/js/plugins/bootstrap.min.js');?>"></script>
    <script src="<?php echo base_url('assets/js/pcoded.min.js');?>"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    <!-- Buttons JS -->
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- CSRF Protection for AJAX -->
    <script>
        // Helper function to get cookie value (must be defined first)
        function getCookie(name) {
            var nameEQ = name + "=";
            var ca = document.cookie.split(';');
            for(var i = 0; i < ca.length; i++) {
                var c = ca[i];
                while (c.charAt(0) === ' ') c = c.substring(1, c.length);
                if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
            }
            return null;
        }
        
        // Setup jQuery to automatically include CSRF token in AJAX requests
        $(document).ready(function() {
            $.ajaxSetup({
                beforeSend: function(xhr, settings) {
                    // Only add CSRF token for POST, PUT, DELETE, PATCH requests
                    if (!/^(GET|HEAD|OPTIONS|TRACE)$/i.test(settings.type) && !this.crossDomain) {
                        xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
                        
                        // Get CSRF token from JavaScript variable (set in header)
                        // This is needed because the cookie is HttpOnly and can't be read by JavaScript
                        var csrfToken = typeof csrfTokenValue !== 'undefined' ? csrfTokenValue : null;
                        
                        // Fallback: try to get from cookie if variable not available (for backwards compatibility)
                        if (!csrfToken) {
                            csrfToken = getCookie('csrf_cookie_name');
                        }
                        
                        // Add CSRF token to POST data
                        if (csrfToken) {
                            if (settings.data) {
                                if (typeof settings.data === 'string') {
                                    // URL encoded string - check if token already exists
                                    if (settings.data.indexOf('csrf_test_name') === -1) {
                                        settings.data += '&csrf_test_name=' + encodeURIComponent(csrfToken);
                                    }
                                } else if (typeof settings.data === 'object' && !(settings.data instanceof FormData)) {
                                    // Object - add CSRF token property (but not for FormData)
                                    if (!settings.data.csrf_test_name) {
                                        settings.data.csrf_test_name = csrfToken;
                                    }
                                } else if (settings.data instanceof FormData) {
                                    // FormData - append CSRF token
                                    if (!settings.data.has('csrf_test_name')) {
                                        settings.data.append('csrf_test_name', csrfToken);
                                    }
                                }
                            } else {
                                // No data, create new object with CSRF token
                                settings.data = { csrf_test_name: csrfToken };
                            }
                        } else {
                            console.warn('CSRF token not found. Make sure csrfTokenValue is defined in the page header.');
                        }
                    }
                }
            });
        });
        
        // Enhanced fetch wrapper that automatically includes CSRF token
        function csrfFetch(url, options) {
            options = options || {};
            
            // Only add CSRF for POST, PUT, DELETE, PATCH methods
            var method = (options.method || 'GET').toUpperCase();
            if (['POST', 'PUT', 'DELETE', 'PATCH'].indexOf(method) !== -1) {
                // Use the CSRF token from the JavaScript variable (set in header)
                // This is needed because the cookie is HttpOnly and can't be read by JavaScript
                var csrfToken = typeof csrfTokenValue !== 'undefined' ? csrfTokenValue : null;
                
                // Fallback: try to get from cookie if variable not available (for backwards compatibility)
                if (!csrfToken) {
                    csrfToken = getCookie('csrf_cookie_name');
                }
                
                if (csrfToken) {
                    // Set default headers
                    if (!options.headers) {
                        options.headers = {};
                    }
                    options.headers['X-Requested-With'] = 'XMLHttpRequest';
                    
                    // Handle different body types
                    if (options.body) {
                        if (options.body instanceof FormData) {
                            // FormData - append CSRF token
                            options.body.append('csrf_test_name', csrfToken);
                        } else if (typeof options.body === 'string') {
                            try {
                                // Try to parse as JSON
                                var jsonBody = JSON.parse(options.body);
                                jsonBody.csrf_test_name = csrfToken;
                                options.body = JSON.stringify(jsonBody);
                                if (!options.headers['Content-Type']) {
                                    options.headers['Content-Type'] = 'application/json';
                                }
                            } catch(e) {
                                // Not JSON, append as URL encoded
                                options.body += (options.body ? '&' : '') + 'csrf_test_name=' + encodeURIComponent(csrfToken);
                                if (!options.headers['Content-Type']) {
                                    options.headers['Content-Type'] = 'application/x-www-form-urlencoded';
                                }
                            }
                        }
                    } else {
                        // No body - create URL encoded body with CSRF token
                        options.body = 'csrf_test_name=' + encodeURIComponent(csrfToken);
                        if (!options.headers['Content-Type']) {
                            options.headers['Content-Type'] = 'application/x-www-form-urlencoded';
                        }
                    }
                } else {
                    console.error('CSRF token not found. Make sure csrfTokenValue is defined in the page header.');
                }
            }
            
            return fetch(url, options);
        }
    </script>

<!-- Apex Chart -->
<script src="<?php echo base_url('assets/js/plugins/apexcharts.min.js');?>"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>


<!-- custom-chart js -->
<script src="<?php echo base_url('assets/js/pages/dashboard-main.js');?>"></script>
<script>
    // Function to format the date and time like 20-September-2024 10:20:30 AM
    function formatDateTime() {
        const months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        let now = new Date();

        // Format date
        let day = String(now.getDate()).padStart(2, '0');
        let month = months[now.getMonth()];
        let year = now.getFullYear();

        // Format time
        let hours = now.getHours();
        let minutes = String(now.getMinutes()).padStart(2, '0');
        let seconds = String(now.getSeconds()).padStart(2, '0');
        let ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12; // hour '0' should be '12'

        let time = `${hours}:${minutes}:${seconds} ${ampm}`;
        let dateTime = `${day}-${month}-${year} | ${time}`;

        // Update the div with the current time
        document.getElementById('currentTime').innerHTML = dateTime;
    }

    // Call the formatDateTime function every second to update the time
    setInterval(formatDateTime, 1000);

    // Call the function once on page load to display the initial time immediately
    formatDateTime();
</script>
</body>

</html>
