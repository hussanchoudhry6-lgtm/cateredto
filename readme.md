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

grunt --force
```




### Hints & tips
#### Weblink
* Seed downloads all content
*  ``` php artisan changelog:apply ``` checks for changes.


#### SEO
node.js & phantomjs
Takes a html snapshot of every page on the site for google crawler to be served.
[http://www.yearofmoo.com/2012/11/angularjs-and-seo.html]()

#### Analytics
* standard ga designwerkuk@gmail.com
* ecommerce
* goal tunnels

#### Add This
Social plugins digital@designwerk.co.uk

#### Weather Account API
digital@designwerk.co.uk

#### Specials
* To actually make specials work you have to add the discount code in the weblink admin panel



Stick this in your prelive environment .htaccess
```

Options +FollowSymLinks
RewriteEngine On
RewriteBase /

RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^ index.php [L]

```

production .htaccess

```

# Use PHP5.4 as default
#AddHandler application/x-httpd-php54 .php
Options +FollowSymlinks
# HostMonster.com
# .htaccess main domain to subdirectory redirect
# Do not change this line.
RewriteEngine on
RewriteBase /
#RewriteLog rewrite.log
#RewriteLogLevel 5

#RewriteCond %{SERVER_PORT} 80
#RewriteCond %{HTTP_HOST} ^(www.)?cateredto.com$
#RewriteRule ^(.*)$ https://www.cateredto.com/$1 [R=301,L]

RewriteCond %{HTTP_HOST} ^(www.)?cateredto.com$
RewriteCond %{REQUEST_URI} ^/$
RewriteCond %{QUERY_STRING} ^_escaped_fragment_=/?(.*)$
RewriteRule ^ /production/public/snapshots/%1/index.html? [L]

# Change 'subdirectory' to be the directory you will use for your main domain.
RewriteCond %{HTTP_HOST} ^(www.)?cateredto.com$
RewriteCond %{REQUEST_URI} !^/production/public$
RewriteRule ^(.*)$ /production/public/$1

RewriteCond %{HTTP_HOST} ^dev.cateredto.com$
RewriteCond %{REQUEST_URI} !^/prelive/public$
RewriteRule ^(.*)$ /prelive/public/$1

<Files 403.shtml>
order allow,deny
allow from all
</Files>

deny from 95.211.216.85
```