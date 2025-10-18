// Common helpers + print
window.ETC = window.ETC || {};
ETC.num = function(v){ var n = parseFloat(v); return isNaN(n) ? 0 : n; };
ETC.round = function(n, d=2){ const p = Math.pow(10,d); return Math.round(n*p)/p; };

ETC.printResult = function(el){
  try{
    const html = el.innerHTML || '';
    const w = window.open('', '_blank', 'width=800,height=900');
    w.document.write('<!doctype html><html><head><title>Print</title></head><body>' + html + '</body></html>');
    w.document.close();
    w.focus();
    w.print();
    w.close();
  }catch(e){
    window.print();
  }
};

(function($){
  $(document).on('click', '.etc-btn.print', function(){
    var $form = $(this).closest('form');
    var $target = $form.find('.etc-result').get(0);
    if($target){ ETC.printResult($target); }
  });
})(jQuery);
