# My Laragon Projects - Enhanced

A beautiful and functional dashboard for managing your Laragon projects with an enhanced user interface. This dashboard provides an easy way to view, access, and manage all your local projects in one place.

## Features

- **Project Listing**: Automatically scans your Laragon www directory and displays all projects in an organized, visually appealing interface
- **Quick Access**: One-click access to open projects in browser, open project folders in file explorer, or copy project URLs
- **Search Functionality**: Filter through projects with the built-in search bar
- **Server Information**: Displays real-time information about your server software and PHP version
- **PHP Info Viewer**: Modal view for detailed PHP configuration information
- **Responsive Design**: Works on various screen sizes with clean, modern UI
- **Visual Project Cards**: Each project gets its own card with a unique gradient color and project initials as a poster

## Technologies Used

- **PHP**: Backend functionality for scanning directories and server information
- **HTML5 & CSS3**: Frontend structure and styling
- **Tailwind CSS**: For responsive design and UI components
- **JavaScript**: For client-side interactions, search functionality, and modal handling
- **Font Awesome**: For icons and UI elements
- **AJAX**: For dynamic content loading without page refresh

## Installation

1. Place the `index.php` file in your desired location within the Laragon www directory
2. Open your browser and navigate to the file location
3. The dashboard will automatically detect projects in your Laragon www directory (default: `D:\Server\laragon-8.0.1\www`)

## Configuration

The dashboard automatically scans the default Laragon www directory (`D:\Server\laragon-8.0.1\www`). To modify the directory path:

1. Edit the `$directory` variable in the `index.php` file
2. Change the path to your desired project directory

## Usage

- **Browse Projects**: All projects in the configured directory will be displayed as cards
- **Open Project**: Click "Open Project" to launch the project in a new browser tab
- **Open Folder**: Click "Open Folder" to open the project directory in Windows Explorer
- **Copy URL**: Use "Copy URL" to copy the project's URL to your clipboard
- **Search Projects**: Use the search bar to filter projects by name
- **View Server Info**: Check server software and PHP version in the header
- **PHP Info**: Click "View phpinfo()" to see detailed PHP configuration

## Screenshots

Note: The dashboard features:
- A gradient header with server information
- Search functionality for quick project access
- Project cards with unique gradients and project initials
- Action buttons for each project (Open Project, Open Folder, Copy URL)
- Responsive layout that adapts to different screen sizes
- Smooth animations and hover effects

## Customization

The dashboard can be customized by:
- Changing the color scheme in the CSS/Tailwind classes
- Adjusting the project directory path
- Modifying the gradient colors for project cards
- Adding additional functionality

## File Structure

- `index.php`: Main dashboard file containing all the functionality

## Requirements

- Laragon (or a similar local server environment)
- PHP 7.0 or higher
- Modern web browser supporting HTML5, CSS3, and JavaScript ES6

## Contributing

Feel free to fork this project, make improvements, and submit pull requests. Any enhancements to functionality or user experience are welcome.

## License

This project is open source and available under the MIT License.