(function () {
  var toneAccent = {
    green: [38, 225, 132],
    blue: [39, 199, 255],
    orange: [255, 122, 69],
    cyan: [19, 215, 230],
    lime: [140, 255, 102],
    sky: [25, 183, 255],
  };

  function parseCssColor(value) {
    value = String(value).trim();

    var hex = value.match(/^#([0-9a-f]{3}|[0-9a-f]{6})$/i);
    if (hex) {
      var raw = hex[1];
      if (raw.length === 3) {
        raw = raw.split('').map(function (char) { return char + char; }).join('');
      }

      return [
        parseInt(raw.slice(0, 2), 16),
        parseInt(raw.slice(2, 4), 16),
        parseInt(raw.slice(4, 6), 16),
      ];
    }

    var match = value.match(/rgba?\(([^)]+)\)/i);
    if (!match) {
      return null;
    }

    var channels = match[1].split(',').slice(0, 3).map(function (channel) {
      return parseFloat(channel.trim());
    });

    if (channels.length !== 3 || channels.some(function (channel) { return isNaN(channel); })) {
      return null;
    }

    return channels;
  }

  function linearChannel(value) {
    value /= 255;
    return value <= 0.03928 ? value / 12.92 : Math.pow((value + 0.055) / 1.055, 2.4);
  }

  function relativeLuminance(r, g, b) {
    return 0.2126 * linearChannel(r) + 0.7152 * linearChannel(g) + 0.0722 * linearChannel(b);
  }

  function contrastRatio(a, b) {
    var l1 = relativeLuminance(a[0], a[1], a[2]);
    var l2 = relativeLuminance(b[0], b[1], b[2]);
    var lighter = Math.max(l1, l2);
    var darker = Math.min(l1, l2);
    return (lighter + 0.05) / (darker + 0.05);
  }

  function colorDistance(a, b) {
    var dr = a[0] - b[0];
    var dg = a[1] - b[1];
    var db = a[2] - b[2];
    return Math.sqrt(dr * dr + dg * dg + db * db);
  }

  function getToneKey(thumb) {
    for (var key in toneAccent) {
      if (Object.prototype.hasOwnProperty.call(toneAccent, key) && thumb.classList.contains('tone-' + key)) {
        return key;
      }
    }
    return 'green';
  }

  function getBadgeColor(thumb) {
    var computed = window.getComputedStyle(thumb);
    return parseCssColor(computed.getPropertyValue('--badge-color')) || toneAccent[getToneKey(thumb)];
  }

  function shouldUseInverseBadge(img, thumb) {
    var width = img.naturalWidth;
    var height = img.naturalHeight;
    var badgeColor = getBadgeColor(thumb);

    if (!width || !height) {
      return false;
    }

    var canvas = document.createElement('canvas');
    var sourceWidth = Math.max(1, Math.round(width * 0.28));
    var sourceHeight = Math.max(1, Math.round(height * 0.28));
    var sampleWidth = 18;
    var sampleHeight = Math.max(18, Math.round((sourceHeight / sourceWidth) * sampleWidth));

    canvas.width = sampleWidth;
    canvas.height = sampleHeight;

    var context = canvas.getContext('2d', { willReadFrequently: true });
    if (!context) {
      return false;
    }

    try {
      context.drawImage(img, 0, 0, sourceWidth, sourceHeight, 0, 0, sampleWidth, sampleHeight);
      var data = context.getImageData(0, 0, sampleWidth, sampleHeight).data;
      var total = 0;
      var count = 0;
      var red = 0;
      var green = 0;
      var blue = 0;

      for (var y = 0; y < sampleHeight; y++) {
        for (var x = 0; x < sampleWidth; x++) {
          if (x < 2 && y < 2) {
            continue;
          }
          var idx = (y * sampleWidth + x) * 4;
          var alpha = data[idx + 3];
          if (alpha < 128) {
            continue;
          }
          var r = data[idx];
          var g = data[idx + 1];
          var b = data[idx + 2];
          total += relativeLuminance(r, g, b);
          red += r;
          green += g;
          blue += b;
          count += 1;
        }
      }

      if (!count) {
        return false;
      }

      var avg = [red / count, green / count, blue / count];
      var avgLuma = total / count;
      var badgeContrast = contrastRatio(avg, badgeColor);
      var accentDistance = colorDistance(avg, badgeColor);

      if (avgLuma > 0.68) {
        return true;
      }

      if (accentDistance < 96 && badgeContrast < 4.0) {
        return true;
      }

      if (avgLuma > 0.48 && badgeContrast < 2.4) {
        return true;
      }

      return false;
    } catch (err) {
      return false;
    }
  }

  function updateThumb(thumb) {
    var img = thumb.querySelector('.thumb img');
    if (!img) {
      return;
    }

    var applyTone = function () {
      if (shouldUseInverseBadge(img, thumb)) {
        thumb.classList.add('is-cover-light');
      } else {
        thumb.classList.remove('is-cover-light');
      }
    };

    if (img.complete && img.naturalWidth > 0) {
      applyTone();
      return;
    }

    img.addEventListener('load', applyTone, { once: true });
  }

  function init() {
    var thumbs = document.querySelectorAll('.post-card .thumb');
    thumbs.forEach(updateThumb);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
