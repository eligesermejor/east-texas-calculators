(function($){
  function calc($form){
    const L = ETC.num($form.find('[name="length"]').val());
    const W = ETC.num($form.find('[name="width"]').val());
    const H = ETC.num($form.find('[name="height"]').val());
    const openings = ETC.num($form.find('[name="openings"]').val());
    const wastePct = ETC.num($form.find('[name="waste"]').val())/100;
    const sheet = $form.find('[name="sheet"]').val();
    const studs = $form.find('[name="studs"]').val();

    const perimeter = 2*(L+W);
    const openingArea = openings * 15;
    const wallArea = (perimeter * H) - openingArea;
    const areaWithWaste = wallArea * (1 + wastePct);

    const sheetArea = (sheet === '4x12') ? 48 : (sheet === '4x10') ? 40 : 32;
    const sheets = Math.ceil(areaWithWaste / sheetArea);

    let screwsPerSheet;
    if (studs === '24'){
      screwsPerSheet = (sheet === '4x12') ? 40 : (sheet === '4x10') ? 34 : 28;
    } else {
      screwsPerSheet = (sheet === '4x12') ? 48 : (sheet === '4x10') ? 40 : 32;
    }
    const screwsTotal = sheets * screwsPerSheet;

    const compoundPer100 = 0.4;
    const coats = 2;
    const compoundGallons = (areaWithWaste/100) * compoundPer100 * coats;

    $form.find('.etc-result').html(
      `<div class="etc-card">
        <div class="etc-grid">
          <div><strong>Wall Area:</strong> ${ETC.round(wallArea)} ft²</div>
          <div><strong>With Waste:</strong> ${ETC.round(areaWithWaste)} ft²</div>
          <div><strong>Sheet Size:</strong> ${sheet.replace('x','×')}</div>
          <div><strong>Sheets Needed:</strong> ${sheets}</div>
          <div><strong>Screws (approx):</strong> ${screwsTotal}</div>
          <div><strong>Joint Compound (approx):</strong> ${ETC.round(compoundGallons)} gal</div>
        </div>
        <div class="etc-small" style="margin-top:.5rem">Estimates for planning only. Check local code and product specs.</div>
      </div>`
    );
  }

  $(function(){
    $(document).on('click', '.etc-drywall .etc-calc', function(){
      calc($(this).closest('form'));
    });
  });
})(jQuery);
