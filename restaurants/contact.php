<?php 
  $pageTitle = "Contact Us";
  $headerImage = "assets/contact.jpg";
  $pageKey = "contact";
  include './includes/header.php';
?>
    <div class="grid lg:grid-cols-2 gap-12">
      <!-- Contact Information -->
      <section class="space-y-8">
        <div class="px-4 md:px-0">
          <h2 class="text-2xl font-bold text-gray-800 mb-6">Get in Touch</h2>
          <p class="text-gray-600 mb-6">
            We'd love to hear from you! Whether you have questions about our menu, want to make a
            reservation, or need information about private events, don't hesitate to reach out.
          </p>
        </div>

        <div class="bg-white rounded-lg md:shadow-lg p-6 md:border border-gray-200">
          <h3 class="text-xl font-semibold text-gray-800 mb-4">Restaurant Information</h3>

          <div class="space-y-4">
            <div class="flex items-start">
              <div class="flex-shrink-0 w-6 h-6 bg-red-100 rounded-full flex items-center justify-center mr-3 mt-1">
                <span class="text-white text-sm">📍</span>
              </div>
              <div>
                <h4 class="font-semibold text-gray-800">Address</h4>
                <p class="text-gray-600">123 Main Street<br>Little Italy, NY 10013</p>
              </div>
            </div>

            <div class="flex items-start">
              <div class="flex-shrink-0 w-6 h-6 bg-red-100 rounded-full flex items-center justify-center mr-3 mt-1">
                <span class="text-white text-sm">📞</span>
              </div>
              <div>
                <h4 class="font-semibold text-gray-800">Phone</h4>
                <p class="text-gray-600">(555) 123-4567</p>
              </div>
            </div>

            <div class="flex items-start">
              <div class="flex-shrink-0 w-6 h-6 bg-red-100 rounded-full flex items-center justify-center mr-3 mt-1">
                <span class="text-white text-sm">📧</span>
              </div>
              <div>
                <h4 class="font-semibold text-gray-800">Email</h4>
                <p class="text-gray-600">info@bellavista.com</p>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white md:rounded-lg md:shadow-lg p-6 md:border border-gray-200">
          <h3 class="text-xl font-semibold text-gray-800 mb-4">Opening Hours</h3>
          <div class="space-y-2">
            <div class="flex justify-between">
              <span class="text-gray-600">Monday - Thursday</span>
              <span class="text-gray-800 font-medium">5:00 PM - 10:00 PM</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Friday - Saturday</span>
              <span class="text-gray-800 font-medium">5:00 PM - 11:00 PM</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Sunday</span>
              <span class="text-gray-800 font-medium">4:00 PM - 9:00 PM</span>
            </div>
            <div class="mt-4 p-3 bg-yellow-50 rounded-lg">
              <p class="text-sm text-yellow-800">
                <strong>Note:</strong> We're closed on major holidays. Please call ahead for special events.
              </p>
            </div>
          </div>
        </div>

        <div class="bg-white md:rounded-lg md:shadow-lg p-6 md:border md:border-gray-200">
          <h3 class="text-xl font-semibold text-gray-800 mb-4">Reservations</h3>
          <p class="text-gray-600 mb-4">
            For parties of 6 or more, we recommend making a reservation. Walk-ins are welcome
            based on availability.
          </p>
          <div class="space-y-2">
            <p class="text-gray-600"><strong>Reservation Hours:</strong> Daily 2:00 PM - 9:00 PM</p>
            <p class="text-gray-600"><strong>Private Events:</strong> Available for groups of 20+</p>
          </div>
        </div>
      </section>

      <!-- Contact Form -->
      <section>
        <div class="bg-white md:rounded-lg md:shadow-lg p-6 md:border md:border-gray-200">
          <h2 class="text-2xl font-bold text-gray-800 mb-6">Send us a Message</h2>

          <form action="contact.php" method="POST" class="space-y-6">
            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                <input type="text" id="first_name" name="first_name" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent">
              </div>
              <div>
                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                <input type="text" id="last_name" name="last_name" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent">
              </div>
            </div>

            <div>
              <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
              <input type="email" id="email" name="email" required
                     class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent">
            </div>

            <div>
              <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
              <input type="tel" id="phone" name="phone"
                     class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent">
            </div>

            <div>
              <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
              <select id="subject" name="subject" required
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent">
                <option value="">Select a subject</option>
                <option value="reservation">Reservation Inquiry</option>
                <option value="private_event">Private Event</option>
                <option value="feedback">Feedback</option>
                <option value="catering">Catering Services</option>
                <option value="other">Other</option>
              </select>
            </div>

            <div>
              <label for="party_size" class="block text-sm font-medium text-gray-700 mb-2">Party Size (if applicable)</label>
              <input type="number" id="party_size" name="party_size" min="1" max="50"
                     class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
            </div>

            <div>
              <label for="preferred_date" class="block text-sm font-medium text-gray-700 mb-2">Preferred Date (if applicable)</label>
              <input type="date" id="preferred_date" name="preferred_date"
                     class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
            </div>

            <div>
              <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
              <textarea id="message" name="message" rows="5" required
                        placeholder="Please share any additional details or special requests..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"></textarea>
            </div>

            <div class="flex items-center">
              <input type="checkbox" id="newsletter" name="newsletter"
                     class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
              <label for="newsletter" class="ml-2 block text-sm text-gray-700">
                Subscribe to our newsletter for special offers and events
              </label>
            </div>

            <button type="submit"
                    class="w-full bg-red-600 text-white py-3 px-6 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition duration-200 font-medium">
              Send Message
            </button>
          </form>

          <?php
          if ($_SERVER["REQUEST_METHOD"] == "POST") {
              $first_name = htmlspecialchars($_POST['first_name'] ?? '');
              $last_name = htmlspecialchars($_POST['last_name'] ?? '');
              $email = htmlspecialchars($_POST['email'] ?? '');
              $phone = htmlspecialchars($_POST['phone'] ?? '');
              $subject = htmlspecialchars($_POST['subject'] ?? '');
              $party_size = htmlspecialchars($_POST['party_size'] ?? '');
              $preferred_date = htmlspecialchars($_POST['preferred_date'] ?? '');
              $message = htmlspecialchars($_POST['message'] ?? '');
              $newsletter = isset($_POST['newsletter']) ? 'Yes' : 'No';

              if (!empty($first_name) && !empty($last_name) && !empty($email) && !empty($subject) && !empty($message)) {
                  echo '<div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-md">';
                  echo '<div class="flex">';
                  echo '<div class="ml-3">';
                  echo '<h3 class="text-sm font-medium text-green-800">Message Sent Successfully!</h3>';
                  echo '<div class="mt-2 text-sm text-green-700">';
                  echo '<p>Thank you, ' . $first_name . '! We have received your message and will get back to you within 24 hours.</p>';
                  echo '</div>';
                  echo '</div>';
                  echo '</div>';
                  echo '</div>';
              } else {
                  echo '<div class="mt-6 p-4 bg-red-50 border border-red-200 rounded-md">';
                  echo '<div class="flex">';
                  echo '<div class="ml-3">';
                  echo '<h3 class="text-sm font-medium text-red-800">Error</h3>';
                  echo '<div class="mt-2 text-sm text-red-700">';
                  echo '<p>Please fill in all required fields.</p>';
                  echo '</div>';
                  echo '</div>';
                  echo '</div>';
                  echo '</div>';
              }
          }
          ?>
        </div>
      </section>
    </div>

    <!-- Map Section -->
    <section class="mt-12 md:border border-gray-200 md:rounded-lg">
      <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Find Us</h2>
      <div class="bg-white rounded-lg md:shadow-lg p-6">
        <div class="bg-gray-200 h-64 rounded-lg flex items-center justify-center">
          <div class="text-center text-gray-600">
            <p class="text-lg font-medium">Interactive Map</p>
            <p class="text-sm mt-2">123 Main Street, Little Italy, NY 10013</p>
            <p class="text-sm mt-4">
              <a href="https://maps.google.com/?q=123+Main+Street,+Little+Italy,+NY+10013"
                 target="_blank"
                 class="text-red-600 hover:text-red-700 underline">
                View on Google Maps
              </a>
            </p>
          </div>
        </div>
        <div class="mt-4 text-sm text-gray-600">
          <p><strong>Parking:</strong> Street parking available. Valet service on weekends.</p>
          <p><strong>Public Transit:</strong> Subway stations within 2 blocks (Lines 4, 6, N, Q, R, W)</p>
        </div>
      </div>
    </section>
  
  
<?php include './includes/footer.php' ?>