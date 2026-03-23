import os

def consolidate_codebase(root_folder, output_file_name="consolidated_code.txt"):
    """
    Consolidates all .php, .html, .css, and .js files into a single .txt file.
    Also includes the .gitignore and README.md.
    It will ignore the config/ folder and any temporary/log files.
    """
    file_paths = []
    
    # Walk through the directory
    for foldername, subfolders, filenames in os.walk(root_folder):
        # Skip specific directories
        if foldername.startswith(os.path.join(root_folder, 'config')):
            continue
        if foldername.startswith(os.path.join(root_folder, '.git')): # Skip .git folder
            continue
        if foldername.startswith(os.path.join(root_folder, 'vendor')): # Skip vendor if it exists
            continue

        for filename in filenames:
            # Add files with specific extensions
            if filename.endswith(('.php', '.html', '.css', '.js', '.md', '.txt', '.gitignore')):
                file_paths.append(os.path.join(foldername, filename))

    # Write the content to the output file
    with open(output_file_name, 'w', encoding='utf-8') as outfile:
        for file_path in file_paths:
            try:
                with open(file_path, 'r', encoding='utf-8') as infile:
                    outfile.write(f"--- START OF FILE: {file_path} ---\n\n")
                    outfile.write(infile.read())
                    outfile.write(f"\n\n--- END OF FILE: {file_path} ---\n\n")
                    outfile.write("="*80 + "\n\n") # Separator
            except Exception as e:
                outfile.write(f"!!! ERROR READING FILE: {file_path} - {e} !!!\n\n")

    print(f"Codebase consolidated into: {output_file_name}")

if __name__ == "__main__":
    # --- Configuration ---
    project_root = "."  # Current directory (where the script is run)
    # IMPORTANT: Make sure the database name in db_connect.php matches your phpMyAdmin.
    # If you used 'shop_db' or 'auto_shop_db', this script doesn't directly interact with it.
    # The script will look for files like:
    # index.php, login.php, register.php, etc.
    # auto_shop/css/style.css, auto_shop/js/scripts.js
    # auto_shop/admin/dashboard.php, etc.
    
    consolidate_codebase(project_root)
    