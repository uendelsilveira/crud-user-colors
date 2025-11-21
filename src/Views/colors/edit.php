<?php
	/*
	 By Uendel Silveira
	 Developer Web
	 IDE: PhpStorm
	 Created: 21/11/2025 03:28:16
	*/
	
	require_once __DIR__ . '/../layout.php'; ?>
	
	<h1>Edit Color</h1>
	
	<form action="index.php?action=update_color" method="post">
		<input type="hidden" name="id" value="<?= $color['id'] ?>">
		
		<label for="name">Color Name:</label>
		<input type="text" name="name" id="name" value="<?= htmlspecialchars($color['name']) ?>" required>
		
		<div class="form-group">
			<label for="hex_color">Color:</label>
			<div class="color-picker-container">
				<input type="color" name="hex_color" id="hex_color" value="<?= $color['hex_color'] ?? '#4f46e5' ?>"
				       class="color-picker">
			</div>
		</div>
		
		<div class="form-actions">
			<a href="index.php?action=list_color" class="btn btn-secondary">
				Back
			</a>
			<button type="submit" class="btn btn-primary">Save</button>
		</div>
	</form>
