-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 27, 2026 at 02:23 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `employee_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'Admin', '$2y$10$45YLvLcsgy2URHuLoy4J0urmQTP.5rplZBf8dAd5jZpIamqw7429a'),
(1, 'Admin', '$2y$10$kDR1LjQpqkzaT3jstzvJXu6s5YZBXda6dihZSfIMIA4whsnBSmi6G'),
(1, 'Admin', '$2y$10$EP4gopbyl7gVeFmOJ5yzO.ng12HFNq1U/xVhyPhWBz6505aEkXXm.'),
(1, 'Admin', '$2y$10$lmRtED7IwxyeeOyWxAG4NO7nr5cVKzzvL3xrKjPURJmBvx5VlxDfS'),
(1, 'Admin', '$2y$10$i.2sn3THruvgsY1.nj1zUeA1mClAer71fMVXXs2TnEECajCFew/GO'),
(1, 'Admin', '$2y$10$FwOncR2noaD99eRNQRhSOeVJJFAqNaK1IKNzK8oz56crk4BrvvufS'),
(1, 'Admin', '$2y$10$dXm8/3m.AENN3aH2zGuCPezKVqjimyZ0jw2wARAHDzOelG.5ZrNW.'),
(1, 'Admin', '$2y$10$SJT7O5vdS1QiWzXHy7rlK.wfaCVUOAFUgVie.YqeA9qIv6Vo7rPUG'),
(1, 'Admin', '$2y$10$HWVnq8.MvYz.EcCKy4KjBOjgDhAk83Ih.CdXGPoP9M847Eeyid1qW'),
(1, 'Admin', '$2y$10$TQKiQrlSiSnn0JPpYQU1F.mTIIcRNLNXHYgSjlF4y/LEJ5TW7IoVG'),
(1, 'Admin', '$2y$10$jxYxGZFVpfg2fXizxW9CqeFjMkO3oObUubj2PDNvyjT6nw.JMBmqe'),
(1, 'Admin', '$2y$10$2VE4r9YpTx6lugyMXlFypOmSKyUdK.p56fWC51v4w7em9oxQdonMG'),
(1, 'Admin', '$2y$10$CwBbkFoKiBbBH6QSyXM.SuPKhQph3i6h3wzZo73AB5ii5qLRVDYMW'),
(1, 'Admin', '$2y$10$kQvbxHEy7Px.FYSPTnBDfuTh5ng9FDUuSVkwNlT/V/nBKagNvFVru'),
(1, 'Admin', '$2y$10$LVJWCxHzLGjFCMY0fVVkAOU53.nuXY0sHiH.JxmTpCzy0y0m84Knm'),
(1, 'Admin', '$2y$10$rRkxwhVfwQzHr1X0aLYnU.1xISMrGLCz7ZbB.ZFnMcR9mb/DFgvrS'),
(1, 'Admin', '$2y$10$A1McN1bBAGPggB.ImOjhCuBM5Zh1VC7gNViKrM2E2RTWka7JKfAsS'),
(1, 'Admin', '$2y$10$Go6D9Y678PDcxOfJOebAIO2QuF/vE.jyF0t0kBM6cbqbc3uLuMQmy'),
(1, 'Admin', '$2y$10$dAhp6ejHmgREcQ4gaG5vOuGTwp0.9WqPDcXQc3JjKeT1Po1ADHMUy'),
(1, 'Admin', '$2y$10$RKNDWI9qAXbO4zF6sH8Mv.LIteqkycIIrzrJamepFm/wVlYIH/1u2'),
(1, 'Admin', '$2y$10$rBwfBVi8Kfb9vcSk2TxUX.BeCBqReWUtVwrIxiYog5AEv9U1MqSnW'),
(1, 'Admin', '$2y$10$ObLbLEOIknVn1Eq.wzWmMuTzPpyveNJ.KUzNE6U5xXCoGPASuIUIG'),
(1, 'Admin', '$2y$10$vcOu9Es0CadnE0AJKAUWBu3nRRKFHernuKu8w5nUuK5xwFCxsBrNW'),
(1, 'Admin', '$2y$10$Y3nvG5G2fOgvwMZHKLXJIOPtunH6pBgKn7fU7JwkuYDHXKoIay8c.'),
(1, 'Admin', '$2y$10$gK0FHzRd7W4KrCRm/EfofeZ3Iagv42EtuzlNTMI/WmBaHk.i/2g/m'),
(1, 'Admin', '$2y$10$v38PKDV51uwVYNgGfGfgQOMAY7dLBjlxwbufXFzb8jLp.TIXZARUK'),
(1, 'Admin', '$2y$10$R3zV81ciXvPck3eo4pABfeW9Xjl/TeZpp6nDPuJW5TFHI3l7xM7WG'),
(1, 'Admin', '$2y$10$viNKK.4lUcRPpAsjr6bmjeo4GP/0jN7eqHd0cNHTmmhNOVkFjKgu6'),
(1, 'Admin', '$2y$10$6vNUtT5147Zqf97nkUBrUe48jz3MwBIUHG6zVW2OridlJ7UcEuWKG'),
(1, 'Admin', '$2y$10$7vo2eIfBcqeNmX3iUWv8d.LuIfHen.UD4QEM7pIepardmejZuXSR.'),
(1, 'Admin', '$2y$10$5xFXO9tp/.ph9im9Cwi6hezE8A5tD3Kg.mzlMNQEc.msplPEbWwii'),
(1, 'Admin', '$2y$10$3QV7rU/mSMY0TIRZZ6fcWuH4XlqUzBa41RUQDZFXaaO4FsXSoG6/a'),
(1, 'Admin', '$2y$10$bDx0rJeG89LKfOmpf0s51.ZAHuGLppc3OKAz6SKpERejChNj2WdNW'),
(1, 'Admin', '$2y$10$8uiLOnI8Acpu0Sg6Zq7bouE1YQLlivvrFrn.ztdD..ad4JVLy00w2'),
(1, 'Admin', '$2y$10$C/ZBpzs8Wv8yvMz7vWrwGe3VFZC3HJZdwY/3pMQ7AYS3vtDZelJaW'),
(1, 'Admin', '$2y$10$8e8lpiBAqeHcHGnvLjswgutNAiYsOOaExeoeT0.6gzIPgzenOC74a'),
(1, 'Admin', '$2y$10$RZcAs3HQiQF3r55sqjbqXOsDj./lwD3qVxtxHlEcjBjsovmhTA/C.'),
(1, 'Admin', '$2y$10$n8pDCTaVwB2.oIT3zmMH0urAlyPQQNmsHLQe8biX/EjlOfGxxyxNO'),
(1, 'Admin', '$2y$10$XjfLij96Bi/P3.7v61Bft.e4pQFuCl2G9DCWTwhBQNGfHV81wSWsu'),
(1, 'Admin', '$2y$10$L6WjbZI/KH5ECQIu2xQr2.mrarqfsvZDIY8sCVzJz63tMR19xY0Im'),
(1, 'Admin', '$2y$10$4/extFHf07LlV98LsPTScejMIlS77LCyYEZAxpXwPF0szhVzQPTPu'),
(1, 'Admin', '$2y$10$pnohUVOOOM/dfigHLmeBQOpwtpts0nhSfhdZj8IlfSS.CALGioKXO'),
(1, 'Admin', '$2y$10$VMSAp50d2YEQbTgTE2UufO4PQjoz3YFakeVN5H5usXS7TIWT35gWq'),
(1, 'Admin', '$2y$10$YFK5pQnnUX4PvAi9T5WS3OIC4ppsa8GxfRovHoULPJ7g33BDuePVu'),
(1, 'Admin', '$2y$10$o6xCeEiKNbR5h.HjUPV18.xPrt5SwpmE/Phah8INqTbTabBKLCbl.'),
(1, 'Admin', '$2y$10$3k.WMzsIDIyhVvrlRvDEveXita.iBD3jot1/FSvbRbElKjRb3ZUQ2'),
(1, 'Admin', '$2y$10$m/FRRe0WvdV1u5u69HNC0.eYUtCS6K3jv.SGBhHYsCcaoCzMbjeai'),
(1, 'Admin', '$2y$10$vPc642n8MXwenWQ63LFZfOlYPig9L0ZKEtHMZyclfF/BIEzCYmPqS'),
(1, 'Admin', '$2y$10$GNNAjCeqOZEcwX.CfJE7ke4BWpiuvFCzrigSFle8nQhVYlIAOnipe'),
(1, 'Admin', '$2y$10$lGr2Lj4/5DsESLTIRo7scuzxBiaJ.qThX9.4XvV7ohXJOONWPu3dy'),
(1, 'Admin', '$2y$10$3wSlYfLC/HEd9xJcrYcveucKdojOQXySuZXr76mdB2zRO/hyY0gze'),
(1, 'Admin', '$2y$10$YqFG8IwsdLSe2VkDma9RJOusjoGQKPBt/bqfVzqEmDTbNbyVSffqy'),
(1, 'Admin', '$2y$10$spEaV4LoD/U.GzZI2JAur.9aVSxopGTq21U1WhbEMf06gO9DmrjEi'),
(1, 'Admin', '$2y$10$jLb1CD7radLMho16P5vcou0SQ4MwVLr/07TXiGqYAOEvpgZG1qtVm'),
(1, 'Admin', '$2y$10$3ZwFerJXHXYLCE0hb1gqL.0e3ceX4/2dsQ4WiY4289ejBndQo5R4u'),
(1, 'Admin', '$2y$10$VGJAFDtnzzbQrcDB2F3RGOOv0drYU2WiNsOFW7/Q.A/YxOI6eQkUC'),
(1, 'Admin', '$2y$10$OQzU5v6OKtoZzONE6w4Yy..2/cHZPlBwEvD2gZwiRx/svTJDMRvAS'),
(1, 'Admin', '$2y$10$BlQiIjC7coGfthiPYHgeU..uNceX.X5nYR7HtVLDgqtFXd2Ph1ml2'),
(1, 'Admin', '$2y$10$XPskEUpI975.Bd4FrHpjKuhWbdrjl3rwoqAmsHCtfiq1Z9EfoEILK'),
(1, 'Admin', '$2y$10$eM/c4i1EsfA6T3uvn36eJ.d7ZTGVjViFI.05gcwhQ0gihPKpJ8Nbe'),
(1, 'Admin', '$2y$10$.QEKNsXHKqI.3HtdgX8M.eoGjVwrnpRKMZlNbC9vI8UEAdaYi2vt2'),
(1, 'Admin', '$2y$10$hu2.6lzcoitGLbBWUqjHLOTCyY2SVAUD9jnwBYY.GG7XHWIYw.z5W'),
(1, 'Admin', '$2y$10$0LGT/glkhkKlOuCeNoAYq.Ql9D2HKz0ryiSrCkkGxjVnMomaErsVe'),
(1, 'Admin', '$2y$10$4cfyIaPW29JjRjjEq1/xqe3M/sMnhUCVNnoUJRj7LpdyjAugWuHae'),
(1, 'Admin', '$2y$10$w4oy5NgWJyi1qr7V4AYNNejUzDgmxPDlrIn4OZxAKBR5qNMV4tXFu'),
(1, 'Admin', '$2y$10$NAoR5z5gvwC2K7lopZ8dGuurIFxVA9rZLrqL/kamfyMJXVyUomOZe'),
(1, 'Admin', '$2y$10$KQnlNZCwZ7UwSB7P7Njede/Bc/WSQvMinWnRGkZqsKeJpTQ5OhcOK'),
(1, 'Admin', '$2y$10$ZRf6ywn2hpjIS/rh9B7qhOR/zAXd5CTfqt5J6Luyi12C7Lgc/zMia'),
(1, 'Admin@gmail.com', '$2y$10$CYGA6AB5kLaSkfTWQXB3o.Y8Xo62wJ6hddxM/qbSJH4PkPYY8BCd.'),
(1, 'Admin@gmail.com', '$2y$10$ShjZuiX1lAY3VehDrfnyXeqSDz0hu1q/60WMZJ1IMT/IvCJ2Tcb8S'),
(1, 'Admin@gmail.com', '$2y$10$eq0CkF8YVKOskG7TudvOs.356x3lrfU72xzBVZB8i5YbLY1UiU5V6'),
(1, 'Admin', '$2y$10$XBs2lX5hzx3OG8d2OLOWUu.6CkdsGYLt2QMWwoL0xr9Vkyyj9S.jO'),
(1, 'Admin', '$2y$10$o.7Crg.nvtsMikIg/KfqK.dHA9k3ci8xTM.Fs34HsyaS0NKqhzbxm'),
(1, 'Admin', '$2y$10$8mhJIPIX/YMwimmgBJEpV.3n0N67lauGvYSR8qZHVFogbBVi31e3S'),
(1, 'Admin', '$2y$10$Fxoizxo31HuyxOpm.PwMo.kQsJuUue.QYI04a5Pthk3CwB97Fk3e.'),
(1, 'Admin', '$2y$10$WpnOkk5M7DS0TmZZyM5Xhu7OhmazmhpkUqrG1zOqwDAmm5phg8Hl.'),
(1, 'Admin', '$2y$10$S.xnLCpFwQqu4vAYzhuDEeQG.gctTtUCCIFoK04EP7pF7gt7/5en2'),
(1, 'Admin', '$2y$10$73oolbw2SX4z6u5s6nDNrOjaOX14hJkFLkYpeICw.p1G2hNS9sO0.'),
(1, 'Admin', '$2y$10$cVQSlVEkdPKwHIX3usfoI.KX5NLpEZbRdxbv6LlsKALq0oTr6umUe'),
(1, 'Admin', '$2y$10$UlFyN1YXVwhV1Ubq8JajA.31EGuk4h8thS.MnWWzdEzGBYcseQSX2'),
(1, 'Admin', '$2y$10$7YCFBzjL3duk0ekFrikZHuQxOZFQdRODcB33RRG2l3wOoZ6y2aU8a'),
(1, 'Admin', '$2y$10$k6mW9WElgyxP22Zam93VCe2C4l48l1qeR/bOTz18l8YeJrcpNpfmu'),
(1, 'Admin', '$2y$10$lLEg4g8..HmJXq.DlsEDI.Fccj5fPFPlKCrlE7fGycAPgO5bM4Edq'),
(1, 'Admin', '$2y$10$q/neI/P1CFbiix.wAWulL.ArtlCcyy74ckJfRTEvKiEDKneb72aBG'),
(1, 'Admin', '$2y$10$NBsQI2iV40yDrIaUNjzHZ.kZ/Q6FklThjDTpL5LVnVWRFW5yZ4rje'),
(1, 'Admin', '$2y$10$zOflDK2lHAhdW7KtgVZMcOTWYm95yQ3Ssy66nFpa43Q128NDkhNd6'),
(1, 'Admin', '$2y$10$/Ap9aOHy.uwFqNof8h2qouWc.Ezundme9OgKvtPiGSytLOuTtvGma'),
(1, 'Admin', '$2y$10$W8CEDOy8gsjXB0xmYLp8TOg80QPCBe2Rc7sSMKpG/WA1sezv.pHP6'),
(1, 'Admin', '$2y$10$Nhrrm5SE9cqETJAkCNT8..oqIIS8vwud97/bP6jqtYIDshFwypIPa'),
(1, 'Admin', '$2y$10$611DSk7mBYq0Gl0pEg/fxepAuljss3l2lA5wYGz23l6HcEMxFnqEO'),
(1, 'Admin', '$2y$10$PHSlLDLtbA/R.D65y6ChU.3CEe/VOwnDUoXGVOl/y87SCC4gxFr9m'),
(1, 'Admin', '$2y$10$iU1Dm4HUBMCkLHe58.zK1esTAYOWTMmvCXTqk9ntqtbaHxvWrWTka'),
(1, 'Admin', '$2y$10$xWy73p0zr0wsnO9XyXR5xuZZt1Ps3OnUfGeh2qmiTlX47Vgt/VN3m'),
(1, 'Admin', '$2y$10$CfqmUch0GqBGOc02Bmz2IOnj0feVreKl77ZtwdNFmO.VuLXNNeA5.'),
(1, 'Admin', '$2y$10$tbNmqk3zjRSK2UuHLrvCd.8gbba8AmlUkaWTUJ4R62JKXIuGifeg.'),
(1, 'Admin', '$2y$10$/OVfjN4gXVsXXgygkXoFzOIU/dCs3yeap3RiFELLBu1I3P0JyDSo6'),
(1, 'Admin', '$2y$10$T/pQbtZdty7YQ.xQzLIMHebUVV/UWZo2K7odPdoj3pdyzSJLv79/S'),
(1, 'Admin', '$2y$10$t8pqiFfkl3aTnFZzwT.Bp.oL4xWcJMciIHke0ZoUTCAc1IM.UQ.im'),
(1, 'Admin', '$2y$10$LjUAUOUs.JADbJDRmkRtue4k7y.K1oXEsZAq494TFk0WuCUDgBJle'),
(1, 'Admin', '$2y$10$d56QumPblaaULjlWM2UDXukOTemGTwJbs5ie41BfzsMWM5tZwy9Qm'),
(1, 'Admin', '$2y$10$twNSNHSGvjY9h2h9DWWO5OQTNqYYcPgsJaaY9uHhwPan.qyDDKZWi'),
(1, 'Admin', '$2y$10$LTHvgVSeFEODMHM9mH94X.RizmqRSnVuDJGzC14gqLeSFe5cnVfKW'),
(1, 'Admin', '$2y$10$b.Y0avlonr1T7pAoWBYBiuTozRLZZiFzGLGkTjcnRAkGvCQNsFrqu'),
(1, 'Admin', '$2y$10$V8Z29EIJEvvMQizU/.jquujz3gcYtSkaWdY0u7QTZ4UKWF4qRZa4e'),
(1, 'Admin', '$2y$10$e0lhK3bV262heS5Rj4M1Pu2YeBcVbJSN7akqs8xcXNWEf6.igqWh.'),
(1, 'Admin', '$2y$10$2Ge.ZPzk8OFd8TJQb5CZX.Tb5Z9yMK3jDbJIiT0Qz3cUi1IoQNUfq'),
(1, 'Admin', '$2y$10$5HU4l1ZsZznwwxuppaEf2udyTLGAaDDUJ49tWMu.E7tveOVy8CpBK'),
(1, 'Admin', '$2y$10$A2xZ9eqv13Wy.Hkz4NCOz.1Fk1cXgDYjN81luff2HAE/Efp3lxQRW'),
(1, 'Admin', '$2y$10$pru6xZhmvbDPhgcBlhGZBu2RcQLjI1if2n6TJaWd14rZJ3TQkLiZa'),
(1, 'Admin', '$2y$10$oVxluoQT.h.GhGmUq4G8m.aDPKWBTYiVW5SVg7PqB68ilGrJWlmQW'),
(1, 'Admin', '$2y$10$8Vftvda7zLX/ou9zjsfDiuuAYg1Sjy1WyvPU4VkI0uWtl1hZfutKa'),
(0, 'Admin', '$2y$10$z2V7cNJM1CafPaut604Cx.FZbS3bJMg192VTfkAjcAXFvGqkUQEsi'),
(0, 'Admin', '$2y$10$7lvq4mFzlsFfq/HEIR95B.uIV6qnKNOAkx3U2AHlasNUjqMNCoFb2');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `order_name` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `name`, `address`, `phone`, `order_name`) VALUES
(2, 'saad', 'gulshan noor', '03280113815', 'pizza'),
(3, 'jannat', 'gulshan noor', '03280113815', 'pizza'),
(4, 'rabia', 'gulshan noor', '03352603400', 'pizza'),
(5, 'rabia', 'gulshan noor', '03352603400', 'pizza'),
(6, 'rabia', 'gulshan noor', '03352603400', 'pizza'),
(7, 'rabia', 'gulshan noor', '03352603400', 'pizza'),
(8, 'rabia', 'gulshan noor', '03352603400', 'pizza');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `order_name` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `address`, `order_name`, `status`, `price`, `quantity`) VALUES
(1, 'hiba', 'Karachi', 'Delicious Pizza', 'confirmed', 44, NULL),
(2, 'hiba', 'Karachi', 'Delicious Pasta', 'confirmed', 20, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`) VALUES
(1, 'burger', 300.00, 'f7.png'),
(2, 'burger', 300.00, 'f7.png'),
(3, 'pasta', 200.00, 'f9.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(1, 'saad', 'irfansaad402@gmail.com', '$2y$10$3Sf3kYhWIIfUED99dN454.v2mMsMdEwqV1GJxqla8af47ZwI15w7G'),
(2, 'jannat', 'jannat@gmaail.com', '$2y$10$kUsHaL8AZQLBaXBtL9nGtO18N9lD6ZxJxhGFErZwumweawYKOV8ne'),
(3, 'rabiya', 'rabiya@gmail.com', '$2y$10$WpfRq9BtXSXn5OH/g0Is7OLuDJl3M.B0S0xglZ8.ni3OLAXAdzP3e'),
(4, 'irfan', 'irfan@gmail.com', '$2y$10$KzncTk.1Wkt/ANpS8DTmPuW3iFImccDaMUAAS7YVNOoqsPcL4G3Gu'),
(5, 'masarat', '123@gamil.com', '$2y$10$zUnzbxtN9q9GGzaKB7bsveQyOSjuZWebj5oJYU9kKOHZzT5XTF25G'),
(6, 'jannat', 'jannat@gmail.com', '$2y$10$S8Nulc0c2JnA9DFWCB4iyeLWQ7NrJPESc2EVmk9Rxq/k1iA1Ht4fe'),
(7, 'saad', 'saad@gmail.com', '$2y$10$rKEy04XIBmqUuOerMd9lN.0cNYGVLgRsZCoKGt.LtqA4B9AUeLK9.'),
(8, 'hiba', 'hiba@gmail.com', '$2y$10$509iEsrb.7EJSk6wh8CbHO4nm3kQMj3Zjm.6bVmj5e2rPNrT6Dq..'),
(9, 'famiya', 'famiya@gmail.com', '$2y$10$/FIVlUKXu8Ju/kKzkJzT5.VXOiKgyBESL5RSoqO9jt4YmCrmdO12.'),
(10, 'umair', 'uamir@gmail.com', '$2y$10$oiNophaDyEK5HOlx7XRaY.kNeeDwmQiiHb1oEircJjQ9nMxYrXelm'),
(11, 'nehal', 'nehal@gmail.com', '$2y$10$RXfHWD93uZe9NDZMmjTAauws6O.YtLVGfsxdMUsm4PsB0LcpeOtrG');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=250;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
