
var webPage = require('webpage');
var fs = require('fs');
var snapshotDir = 'public/snapshots/';
var delay = 1000;

var crawler = {
    queue: [],
    pending: 0,
    saveSitemapSnapshots: function()
    {
        var crawler = this;
        var page = webPage.create();
        page.open('public/sitemap.xml', function(status)
        {
            if (status !== 'success') {
                console.log('Sitemap does not exist, please render it with artisan first.');
                phantom.exit();
            }

            var content = page.content;
            var parser = new DOMParser();
            var xmlDoc = parser.parseFromString(content,'text/xml');
            var loc = xmlDoc.getElementsByTagName('loc');

            console.log(loc.length);

            var urls = [];
            for(var i=0; i < loc.length; i++) {
                urls.push(loc[i].textContent);
            }

            crawler.queue = urls;
            crawler.processNext();
        });
    },
    processNext: function()
    {
        if (this.queue.length == 0) {
            phantom.exit();
        }

        url = this.queue.shift();
        this.fetchAndSave(url);
    },
    fetchAndSave: function(url)
    {
        console.log('Fetching [' + url + ']');
        var hashPath = this.getHashPath(url);
        var filename = this.getSnapshotFilename(hashPath);

        var crawler = this;
        var page = webPage.create();
        page.open(url, function(status)
        {
            if (status !== 'success') {
                console.log('Failed [' + url + ']');
                phantom.exit();
            }
            console.log('Success [' + url + ']');

            window.setTimeout(function()
            {
                var filepath = snapshotDir + filename;
                console.log('Writing [' + filepath + ']');
                fs.write(filepath, page.content, 'w');

                crawler.processNext();
            }, delay);

        });
    },
    getHashPath: function(url)
    {
        var matches = url.match(/#!(.*)$/);
        if (matches && matches[1]) {
            return matches[1];
        }

        return null;
    },
    getSnapshotFilename: function(hashPath)
    {
        hashPath += '/index.html';
        hashPath = hashPath.replace(/^\/+/, '');
        return hashPath;
    }
};

crawler.saveSitemapSnapshots();

setTimeout(function(){
    phantom.exit();
}, 0);