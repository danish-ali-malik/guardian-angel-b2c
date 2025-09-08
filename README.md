
# SASS

To use SASS in your project, follow these steps:

1. Install the `sass` package as a dev dependency by running the following command:
    ```
    npm install sass --save-dev
    ```

2. Install additional dev dependencies required for SASS compilation and post-processing:
    ```
    npm install --save-dev gulp gulp-sass gulp-postcss autoprefixer cssnano browser-sync
    ```

3. Update the `scripts` section in your `package.json` file to include the following:
    ```json
    "scripts": {
         "watch": "gulp",
         "build": "gulp build"
    }
    ```

4. To start watching for changes and compile SASS files, run the following command:
    ```
    npm run watch
    ```

5. To build the project with SASS compilation, run the following command:
    ```
    npm run build
    ```

Make sure to configure your SASS files and gulp tasks according to your project's requirements.

npm install sass --save-dev
npm install --save-dev gulp gulp-sass gulp-postcss autoprefixer cssnano browser-sync

scripts in package.json
"scripts": {
    "watch": "gulp",
    "build": "gulp build"
  },

npm run watch
npm run build