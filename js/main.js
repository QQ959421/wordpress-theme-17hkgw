/**
 * 主题脚本
 */

// 商品展开收起逻辑
if (document.getElementById('toggleProductBtn')) {
    const toggleBtn = document.getElementById('toggleProductBtn');
    const extraProducts = document.querySelectorAll('.extra-product');
    let isExpand = false;

    toggleBtn.addEventListener('click', function() {
        isExpand = !isExpand;
        if (isExpand) {
            extraProducts.forEach(item => item.classList.add('product-show'));
            toggleBtn.innerText = '收起套餐';
        } else {
            extraProducts.forEach(item => item.classList.remove('product-show'));
            toggleBtn.innerText = '查看更多套餐';
        }
    });
}

// 数据动画计数
function animateCount(element, target, duration = 1000) {
    let current = 0;
    const increment = target / (duration / 16);
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = Math.floor(target);
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current);
        }
    }, 16);
}

// 页面加载时启动计数动画
window.addEventListener('load', () => {
    const partnersCount = document.getElementById('partnersCount');
    const fundingCount = document.getElementById('fundingCount');
    const salesCount = document.getElementById('salesCount');

    if (partnersCount) {
        const target = parseInt(partnersCount.textContent);
        partnersCount.textContent = '0';
        animateCount(partnersCount, target);
    }
    if (fundingCount) {
        const target = parseInt(fundingCount.textContent);
        fundingCount.textContent = '0';
        animateCount(fundingCount, target);
    }
    if (salesCount) {
        const target = parseInt(salesCount.textContent);
        salesCount.textContent = '0';
        animateCount(salesCount, target);
    }
});

// 产品卡片悬停效果
const productItems = document.querySelectorAll('.product-item, .article-card');
productItems.forEach(item => {
    item.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-4px)';
    });
    item.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});
