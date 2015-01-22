# Catered To

Catered To is a Vaction Rentals company based in St John, US Virgin Islands, Caribbean. This website is made to improve the online brand image, provide a better user experience when browsing their villas, and allow them to book online.

### Requires

* Composer
* Bower
* Nodejs, Grunt, Sass
* Crons

### Frameworks

* Laravel
* Angular.js

### API integration

* Homeaway API

### Host company

* Host Monster (www.hostmonster.com)

### Websites

* Live [http://cateredto.com]
* Old catered to website - [http://archive.cateredto.com] - un: cateredt pw: Pita123#
* Staging - [http://dev.cateredto.com] - un: cateredt pw: Pita123#
* Dev - [http://dev.cateredto.designwerk.co.uk] - un: dwuser

### Stakeholders

* Tyler Anderson – tyler@cateredto.com (Client)
* Josh Lewis – josh@momentuminteractive.com (Marketing consultant)
* Designwerk (Designers/Developers)

### Plugin

FrozenNode/Laravel-Administrator used to manage:

* Blog posts (Upload/Browse blog images)
* Villas (Rates, Reviews, Custom/standard amenities)
* Pages (About, Privacy, etc)
* Specials

## Setting up

### Back End
#### Laravel IDE Helper
```
php artisan ide-helper:generate
```
#### Clockwork Chrome Extension
[https://github.com/itsgoingd/clockwork-chrome]()
[https://chrome.google.com/webstore/detail/clockwork/dmggabnehkmmfmdffgajcflpdjlnoemp?hl=en]()


### Front End
```
cd public 

npm install grunt grunt-contrib-sass grunt-contrib-concat grunt-ng-annotate grunt-contrib-uglify grunt-contrib-watch grunt-contrib-jshint --save-dev 

sudo apt-get install ruby-sass 
```