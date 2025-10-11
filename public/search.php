<!DOCTYPE html>
<html>
<head>
    <title>Search - MindCanvas Blog</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    
    <main class="search-page">
        <div class="search-container">
            <h1>Search Posts</h1>
            <form method="GET" class="search-form">
                <input type="text" name="q" placeholder="Search for posts..." value="<?php echo htmlspecialchars($keyword); ?>" required>
                <button type="submit">Search</button>
            </form>

           
        </div>
    </main>
  
</body>
</html>