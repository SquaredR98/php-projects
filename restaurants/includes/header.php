<?php 
  $menuClasses = "text-white hover:text-white border px-8 py-2 w-full md:w-auto rounded hover:bg-white/20";
  $headerStyles = "text-white p-4 min-h-72 flex flex-col justify-center items-center relative";
  function getActiveClass($pageKeyValue, $currentMenu) {
    return $pageKeyValue == $currentMenu ? "bg-white/20" : "";
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if(!empty($pageTitle ?? '')): ?>
      <title>Bella Vista &bull; <?php echo $pageTitle ?></title>
  <?php else: ?>
      <title>Bella Vista</title>
  <?php endif; ?>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header 
    class="<?php echo $headerStyles ?>" 
    style="background-image: url('<?php echo $headerImage ?>'); background-size: cover; background-position: center;"
  >
    <div class="bg-black/50 rounded w-full absolute top-0 left-0 right-0 bottom-0 z-[1]"></div>
    <h1 class="text-5xl font-bold relative z-[1]"><?php echo !empty($pageTitle) ? $pageTitle : "Bella Vita" ?></h1>
    <nav class="mt-6 relative z-[1] flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0 w-full md:w-auto">
      <a href="index.php" class="mr-4 <?php echo $menuClasses; ?> <?php echo getActiveClass($pageKey, 'home') ?>">Home</a>
      <a href="menu.php" class="mr-4 <?php echo $menuClasses; ?> <?php echo getActiveClass($pageKey, 'menu') ?>">Menu</a>
      <a href="contact.php" class="<?php echo $menuClasses; ?> <?php echo getActiveClass($pageKey, 'contact') ?>">Contact</a>
    </nav>
  </header>

  <main class="container mx-auto md:px-4 py-8">