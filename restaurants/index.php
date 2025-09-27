<?php 
  $pageTitle = "Who We Are";
  $headerImage = "assets/tables.jpg";
  $pageKey = "home";
  include './includes/header.php';
?>
    <section class="bg-white rounded-lg md:shadow-lg p-6 mb-8 md:border border-gray-200">
      <h2 class="text-2xl font-bold text-gray-800 mb-4">Welcome to Bella Vista</h2>
      <p class="text-gray-600 leading-relaxed mb-4">
        At Bella Vista, we believe that great food brings people together. Our mission is to create
        unforgettable dining experiences by serving authentic Italian cuisine made with the finest
        ingredients and traditional recipes passed down through generations.
      </p>
      <p class="text-gray-600 leading-relaxed">
        From our wood-fired pizzas to our handmade pasta, every dish is crafted with passion and
        attention to detail. We source local ingredients whenever possible and work with trusted
        suppliers to ensure the highest quality in every meal we serve.
      </p>
    </section>

    <section class="grid md:grid-cols-2 md:gap-8 ">
      <div class="bg-gray-50 rounded-lg p-6 md:border md:border-gray-200">
        <h3 class="text-xl font-semibold text-gray-800 mb-3">Our Story</h3>
        <p class="text-gray-600">
          Founded in 1985 by the Rossi family, Bella Vista started as a small trattoria in the
          heart of Little Italy. Today, we continue to honor our heritage while embracing modern
          culinary techniques to create a unique dining experience.
        </p>
      </div>

      <div class="bg-gray-50 rounded-lg p-6 md:border md:border-gray-200">
        <h3 class="text-xl font-semibold text-gray-800 mb-3">Our Values</h3>
        <ul class="text-gray-600 space-y-2">
          <li>• Authentic Italian flavors</li>
          <li>• Fresh, high-quality ingredients</li>
          <li>• Warm, family-friendly atmosphere</li>
          <li>• Exceptional customer service</li>
        </ul>
      </div>
    </section>

<?php include './includes/footer.php' ?>