<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\modules\mineraward\models\CrystalAsset;
use app\modules\mineraward\models\TGameUser;
use app\modules\luckygxcminer\models\TGuessJewelRound;
use app\modules\luckygxcminer\models\TGameConfig;
use app\modules\luckygxcminer\models\TGameConfig;

/**
 * Site controller
 */
class TestController extends Controller {

    public function actionTest() {
        while (true) {
            \app\modules\luckygxcminer\models\CrystalAsset::getInstance()->getPool();
            echo "times:" . (microtime(true) - YII_BEGIN_TIME) . "\n";
        }
    }

    public function actionTest9() {
        $url  = "https://luckyminer.one/blockcity/doMMMTransfer";
        $list = [
            "tmHJ1XKSDXAs3IIKWTy001594" => 946.60614,
        ];
        $curl = new \linslin\yii2\curl\Curl();
        $i    = 1;
        foreach ($list as $user => $value) {
            $id        = "20190403000000000000" . (10000 + $i);
            $postFiled = [
                "to_user"       => $user,
                "amount"        => $value,
                "currency"      => "GXC",
                "remark"        => "资产清退",
                "outTransferNo" => $id,
                "pswd"          => "963852"
            ];
            $post      = json_encode($postFiled);
            $response  = $curl->setOption(CURLOPT_TIMEOUT, 60)
                    ->setOption(CURLOPT_SSL_VERIFYPEER, false)
                    ->setOption(CURLOPT_POST, true)->setRequestBody($post)->setHeaders([
                        'Content-Type'   => 'application/json',
                        'Content-Length' => strlen($post)
                    ])
                    ->post($url);
            var_dump($response);
        }
    }

    public function actionTest1() {
        $url  = "https://luckyminer.one/blockcity/doMMMTransfer";
        $list = [
            "rOiefhCkR2ijkjHi2Lr009420"        => 928.60128,
            "grKBU5aCXzWisuoREWq0776185133"    => 903.63474,
            "X0oxtGnY9hIw6h6qigI0615261857"    => 872.39808, "1a6iaBOBnq9VqyJUERu01549193"      => 812.16, "0DA9oIZXt3BRjKuMrEe005328"        => 790.24608, "lq4giBdIPswkj0lsFux002586"        => 762.33744,
            "qPeK3FY7YEIj1hxj9CX034716385"     => 760.77576, "RO0Ju7eIKzSQwuGbDW8065668074"     => 574.00272, "LyehunOczLUJV2Fa0w2025784373"     => 572.82426, "f3D3ddNgn6VpUvtHpV2004679"        => 526.67928, "eAc9eVkd7sI73uABWyY038823643"     => 500.20092, "Yf21mtcaudAnx62m9Bp041712195"     => 479.03472, "b1qhxS8bDJjviqhalVe09348999"      => 417.7971, "IpVuvDjsHkVD3ZVOFYw007655"        => 401.26464, "4L9hyXioxjvRJKyY6iw001683"        => 465.547, "LrlhRxk428oPI21IpC6005828"        => 368.05932, "0UvKi1WUHYxfop5q5qS002557"        => 364.02408, "Pz4yVhVlCeyyzaCzaQF099012903"     => 360.15876, "ZF2zpxtkn8M74IVuFEh03757704"      => 344.03094, "4nrxMoyT8s5qI2GzFGD002758"        => 309.09132, "fX0qJftm9d6nvxXoU79003270"        => 280.15812, "eJg4jGC6Jpi2S4nX7sJ0473300829"    => 272.6658, "NHYuqzTdruYctl5Bn8l009430"        => 259.74, "nBxlgTlVVIMLG3raVow0431161075"    => 258.3963, "e9G1pinhTECN9upWVRy075689608"     => 240.8031, "aVECcP4wRkyptW4hfWU002613"        => 227.45682, "JgRjkQyK9s3r0hSFrvP008255"        => 220.87764, "BvLH2rk5fJ2Ut4QNlvD004493"        => 218.7, "9OcguxoYCpxxxJdHBij049866029"     => 215.54874, "Hz8q75kgaAul3EAad70002265"        => 213.47136, "ZokprMzIrJiY3ZdaiKa001875"        => 211.76532, "9wtRNOSn6rE4UEtWwxx0297285905"    => 200.07954, "0zWQkThixH97mNbJT4L048687941"     => 198.71928, "7mK8mhrWplCg2YMbdk9001204"        => 198.07452, "8xnaLcdx5TCLDoklg0x008017"        => 193.36554, "AuUjMtf63ymnQeyaLVr003512"        => 185.16438, "XWISQzNepsxyBosQhgN0978136283"    => 180.80856, "lGaC3xw3fv0HI4sr5QU008576"        => 179.52696, "kt381YRmrBZtPULx9QM017870602"     => 176.66658, "Zd3GxQp6ajdQDuCxLdz023291276"     => 158.75892, "AOmUaE2S54u0rY45vAH03409508"      => 154.58904, "4uMyZpo468d6HOkzcGM012882365"     => 153.70182, "YOulq5aUt1GsCzlWqNX084218492"     => 153.44982, "ctt70r7dq2EoxLwwLRn007254"        => 140.74308, "ynubYhXkNxkyxG20NUG085356183"     => 135.53964, "vIUr9hBSuLdspln0yqW007856"        => 129.01014, "RaWri9QbzIOjeKiyEsr0538196432"    => 128.97072, "k4irtN9UPB8oBsWoKVZ006989"        => 128.09412, "pGLou6vkmFF6MXQceh10725301220"    => 126.26658, "LAhpZ1xwhIBhAz5H7kE003579"        => 118.57212, "AGiC9KKon4nUDeow8u70535457824"    => 118.07856, "wjeQs0fREZb1TAxeJF0003482"        => 116.58582, "YRiggkbS7R9irjZ9uFD029232039"     => 111.46428, "kSlg3qxMiXLXmO4X0m20119396567"    => 110.07738, "AAFznBbVJFwntq6BtTr022623684"     => 104.19822, "4zhrbf52Y5FonAIJkj3007480"        => 102.22524, "6L2CpzkYJQYAxHeL3m008482972"      => 99.02682, "Ml8HGqNXEueUeZDpI6j0893267037"    => 90.82656, "B12ueJjjxS82G1yuOv0000347"        => 89.99604, "vpuHqfxsltUS6D5zTd4001109"        => 89.2926, "PRiqCh4bp3toUX2X5JJ05093623"      => 87.59322, "HocE69t91Nx5icJ5tr8008190"        => 86.0508, "4ae303keI6I8EKFUd8m005619"        => 82.98, "HAQOYIofmaK8ogodTjw0147440083"    => 80.8947, "ppbIE3EL6UrA5Q7rYZo008958"        => 73.53846, "jnfGSWdKgAl9EGjmdD60588169529"    => 71.60184, "dl76xw6opk1Gisakcny029240638"     => 70.72506, "RnzV77wNL9MkhFW6MXc005187"        => 70.2486, "M9N4l2PxTwssLNEXFzu009896"        => 70.13142, "K6TsGHa40KYIqU1zXZX0271152926"    => 70.12242, "MAdxE4SC812Z8rye0MH088548131"     => 65.35836, "xWBE9GWtbatLxHaXQdo002254"        => 63.86328, "NwFf2m0REBcN9o5i2vH0453284717"    => 61.49538, "eTQKWdPJzEXmSWY25un0938188510"    => 61.0551, "6BpwLeqz32hyNTanJWO0325220444"    => 60.83838, "4Nbdu2PCAFgm8ystgzz007339"        => 60.81408, "ahZspI51f5W6brwLDBa008959"        => 60.3846, "l5H0gfmlQ3NnLI5AeqX009504"        => 59.72904, "1UTezhkHlJ1kcomwjKX005772"        => 59.21946, "YfMEB939UILsIBi47SG006963"        => 59.04036, "nGi7tqfkaqLLQGdAPYW004542"        => 56.8062, "yk36n7vcbsjmB6DAyeY063669590"     => 55.8126, "0wALl3eBeAwDYBhNVe9002798"        => 55.25928, "3IRIAJxSU8TpocQUAcS041344599"     => 54.97632, "JtC4qdbMvvawfUF52Uh0851106816"    => 54.513, "Z3mIrlMC6XgLXJ5JOu4005925"        => 54.34704, "XSTPUOOllUWPsLEcOTW001935"        => 54.27666, "9Rda8hDcXpKYq2JwmYh005965"        => 53.99622, "TKvwVvjsG8b3YXIamDU0263849"       => 53.86536, "3ceZt3lkSPltSFpIOj9009274"        => 52.55316, "TwL9XonaYjZPQ89GGgb009870"        => 52.01982, "JhHUZVtlQBxw3KOH8Zp0571209704"    => 51.87654, "dM0koqKJL9fAKJJk3LQ006220"        => 51.8256, "9YRHs8v37B1E9GvKoqX0754328368"    => 51.3792, "IfNWMP3N8HX7Wh65Pjw031571504"     => 110.01, "oTexEBQxHkXbfBVudFa006410"        => 51.11982,
            "yjmx7dHjRXxwresRIdo007888"        => 50.19318, "yj3Q61fgmvt5e6FuBeE002801"        => 49.76586, "tp20Kk7zCHp6dL6YmnQ001652"        => 49.2102, "BzPpY7ijvBwqrOKvIOX000205"        => 49.15566, "asQXHrqwIoDEhRqQcLU0360939"       => 48.17214, "PFEN3vlOYDJo6rW3Uab02645275"      => 45.89514, "feqN1wayhcbtQSEW2f3003850"        => 45.2043, "lGJOm1EA0ACup98Egic000209"        => 44.79948, "VwIVQqItPZDVGfMNWFu002201"        => 44.11926, "5qkAsSqKkTXyzpthdfO001884"        => 43.8984, "UHDMheqdwpE6L8PHAet002892"        => 43.61292, "DFzXmaEw2uXhmQ7a1K609391977"      => 43.46442, "oNoo9ZmPkGSY0koIqSH003385"        => 42.81516, "Purb8PaBGCNtfypryeH0285198918"    => 41.58, "mStRsRJ3lncWtv0HppA0890139670"    => 39.7791, "kc52WaDRS13reoVGt6U009579"        => 38.70054, "SkNzDsuX3r31d9fCffe007203"        => 38.42964, "pmVpLCBuLJZ4lPTLLeY055448268"     => 37.77804, "4yOJmC2JL3CL75c6X7r003841"        => 37.008, "b4bkVAMHF0zrylAhIC8006436"        => 36.89964, "vE1e9YozRfOesZ9IoYg0610456958"    => 36.71982, "DxrD7NYcPVw4Ds7Tg10005961"        => 36.35946, "QBJo8x65uhlbEXCn2h0008342"        => 35.99982, "FVHzF2GmOZgc5MPIToy0862445882"    => 35.81946, "fM7SKMg0yrF8Z98bam5004774"        => 35.68554, "D9krByq7aUEnaKbuyhE089558919"     => 35.48178, "01HA3o0kjjQjS3FOodl056553173"     => 34.52364, "UxEXqGZkObYdSAu2K3m001065"        => 33.95196, "iQ5Z3mPPXoBglEN2TIq001593"        => 32.76018, "wTMEIKzyttnmoZnZlMv006918"        => 32.57982, "zYAi7r09364vTd0VzMt0823162338"    => 32.31018, "H3aAgQoNrSPaOpdpJgH005849"        => 32.09688, "xAz7SbdHbySvv2l0f1R001300"        => 31.49982, "4bBrfLvjVewn8aiVjQf007269"        => 31.16322, "WOVtBIy50qhmlCCGTY7000768"        => 30.5271, "EIKWAsAGYDDxYg4xD7h0677165254"    => 30.46554, "TdbaNsdgnkkswM6o05f003248"        => 29.84832, "P0TdUtm0kMiIG2VdCh5001058"        => 29.8197, "PLu7qOTiUDRvbYzQVOi007251"        => 29.54124, "dhIKQkus2POFHRP3dRw0273186535"    => 29.1546, "Rbf0fTf9GfYwmWQdE9h059774763"     => 28.94094, "FLsWDybbcxUtwfR8CZr000470"        => 28.07982, "0PHoVTMw6YiqqB6Kh51001663"        => 27.27828, "8J3i43sXf0At0C9Um9g003728"        => 27.2448, "yzKgfmLV6QI9qg2gB9z002250"        => 27.17658, "msua8tjN9ehp2eMofSy003517"        => 26.89902, "sNuVaUTRejY250oBmIj064344171"     => 26.37, "2TOrG70mLjz1GXXRyfx005462"        => 26.25228, "3nuX5obUwMcQQwfqmfL001156"        => 25.52778, "TeYUnRVsWi4TDDrOA2m008286"        => 25.3134, "EpE5N8nQIUttKW60LPO005048"        => 24.82182, "6MV9HGmWCyfrIIEhBzQ074362647"     => 24.64758, "lcqeBukdwujnzZQLtjc007588"        => 24.40836, "Qi22HbbsyT7JzQgayYI007473"        => 22.85946, "hYroOMlgER37fmeE7Y7041960501"     => 22.31856, "bwRSpNjkXFoxBN3Enpw0123204807"    => 21.24702, "MrmtcHUnEFHNzIamjA6004935"        => 21.01788, "KDKrjdNw0Undt29tmNN010562428"     => 20.62926, "iefCegPjJ4fwib3Nn7H009405"        => 20.37474, "85ZZ1TRwZOTSmn4mkNd01155738"      => 20.1825, "VgUAkNRjWfH4w0prTfK06433195"      => 19.7334, "zZElTlvMq447Jx3Jxi70536246588"    => 19.63836, "Ll1E8aeIDA2E58qHyjM060034155"     => 19.3599, "RpzTBhanrpnDr2Y8vxx044285077"     => 19.31112, "0QkIDHUTplauegjJTO0006970"        => 18.80118, "bqM9NzosplJd2lgUwmr009204"        => 18.6435, "VOJEBifttzevcUGl0Zz008537"        => 18.48618, "aV4r1m03Px7k44Z9J97003876"        => 18.16416, "TBxLfoZhc97OLgorcvl002894"        => 18.08154, "43qK6aREYo3i5ptrLcO036697287"     => 17.99856, "wWDb0S1AJFEUXRRf5tf024890272"     => 17.9892, "OVQaF8FfZKZm7FlBbID0541468665"    => 17.97138, "l4d5xZOjDDtjCklufWB05365700"      => 17.9208, "6N3WgVgjYVHrohYItGd004466"        => 17.82, "ezMIoV6fhCCvXZo8swy007324"        => 17.81838, "pHz9y3pVqbMuL3qetMP000232"        => 17.79984, "ZlEhtaEaTo83u988SPO01207507"      => 17.71128, "cVpcGMLcCJNsrWHRVfe087150411"     => 17.6112, "uyoE0bCIxfCE2yunpox0926229693"    => 17.27946, "bpQmhT4hxN7lQyG2PKG009655"        => 17.22978, "dOQzlX6ueZ3Uo6KTR6N006188"        => 16.74, "qFCrUnNxxDwbq5rmqFI0117121217"    => 16.5069, "aAid2AAeeOIcOFIulxX000784"        => 16.48926, "kIZTZMF01qaty3f1k5x005657"        => 16.28316, "V8HkrqfQNlvCT8oB6Ek0659111892"    => 16.15896, "7TAbBan4EAIwLphRRsx0423313892"    => 15.62508, "9yg74a1CWJLi0HhSKLW003054"        => 15.45984, "xncw6fb10EywmRJHeXA077820835"     => 15.29946, "ZF9b6oOqurevnFxVzze0299653"       => 14.75964, "isgW4rXnZz6VcJKur3M009768"        => 14.56758, "7Vu6FD6XqhAnrFTkrkm003106"        => 14.20164, "yWCIna8lrNLIMD2rzEb009223"        => 13.85964, "bCaoRu9oXsPV3FxG1Gx009919"        => 17.978, "I0C5zerPSNQvhjhS4jK006317"        => 13.4991, "DMZMk1lTZMnKRfHDNS9007465"        => 13.40856, "vUOEhfMFafptKgSNpQ109331330"      => 13.27662, "OihWEeTJeEGxgQQUfZ70978219624"    => 13.176, "5lhPSz4jErpKo6ySMBV0700199510"    => 13.149, "8wZyVECExPCu7PcP8TN0854450339"    => 13.11786, "jWDoME0aONz49vHup9T007906"        => 12.546, "6bODViAklPBm8BTurdd004656"        => 12.49254, "hMmBnnnz5uViBCbebpJ063163170"     => 12.393, "SqySBWnAbsvkqjpk4v0006122"        => 12.31164,
            "oaSznk0i5iJlar0qkKi0336438399"    => 12.01986, "7SbKCTXDsrJknQk65ze0349225385"    => 11.95164, "NkPi0DKiRdMsYsBSSwi007302"        => 11.72052, "opKmlCKAxDYU7c5V66G0464795"       => 11.50074, "U5p89FmZcvysDwE4kHD077380162"     => 11.3166, "BU6sSoPnBJCyJ8oV25F0760107963"    => 10.99332, "DZc2bx6Bi5LZX2c2vnL04973804"      => 10.80018, "20WnbZDeH2wjjYHGydE053436084"     => 10.79928, "Y9M2iNX0zJnxyzlA872007065"        => 10.73988, "QASrh4eIPbMKYAfJ5Bs008657"        => 10.701, "z1avw7f4kwdpsptUhdF009620"        => 10.6956, "S7jfHDKJKNN3dY5t1nX001162"        => 10.24056, "y8wBgX0M2xComJmlOtQ007425"        => 10.1592, "YH9I2Lv9yNYynmWv3IU005282"        => 10.09854, "ynZwhXk4IDwpspBnPJo005706"        => 9.7749, "ZFRybhOUEemxgf2czuB000721"        => 9.73764, "JhDQ3Oq23okEwWNPqLF08793462"      => 9.68958, "eGJQ0ARqQmh5STrlu9i002705"        => 9.52578, "T0eaoOllPqmcL4UT59y05623239"      => 9.3456, "j3BqkXKMH3HZrYHxO8F007516"        => 9.1188, "OuOuJqvpaXZaqtT30rq007678"        => 9.0486, "JVX8ExUeyv0ajMtRvEs004742"        => 8.99928, "INB4f99czUqA2Z9mePm004354"        => 8.9991, "DvAJNvOwpM5d59CV1ub003086"        => 8.99712, "4zyxXEQ6bG8uObtTq3g007345"        => 8.98128, "UATM1AEaPZMLVDpGdk8008115"        => 8.9208, "1yeh83fmgQw5BOBRX0w0543443550"    => 8.8596, "aDNlyFN9XEOhfcI5e1T008863"        => 8.8146, "hv1Is3sF21wWkBM1dGM09486622"      => 8.7984, "5pSNzYWZqbnMrikim55007169"        => 8.775, "BXdE2eraFh4q3MDyTTI0722325460"    => 8.5941, "c4ca4238a0b923820dcc509a6f75849b" => 6.8, "9HGjdVVvAkfOlRuDLY6004886"        => 1902.138, "mbruTfgIQGAA8WrJ0eL004146"        => 1696.17, "gvnJMPU4kPSoewk1PCr0843501561"    => 1615.185, "4bBrfLvjVewn8aiVjQf007269"        => 35.381, "NkPi0DKiRdMsYsBSSwi007302"        => 11.753, "GbCQ4ngUehlrAs5aKgc0244448393"    => 976.467, "MWMDAghNNfa7TjINVlR004816"        => 515.906, "hMmBnnnz5uViBCbebpJ063163170"     => 12.84, "MlCWSbE28dEzAfLEIv3037172970"     => 3.85, "rvyrjdEd4IOQJ8Sork9005091"        => 244.322, "qE5stfapXb9bCjQuXHG004017"        => 3.41, "WTeyFUwGXGhirQwUpg208768901"      => 3.925, "oYv2UIFv1jXw4M9aCy9062863480"     => 13.171, "YfMEB939UILsIBi47SG006963"        => 59.318, "GQNvtWPGA2d6PHyrI7U01078986"      => 10.94, "76IMvpBACSz77oCf4FU039261091"     => 2.615, "vsj6j7iAC6QdQjulR1m001514"        => 14.58, "JhDQ3Oq23okEwWNPqLF08793462"      => 1.169, "lapsN6ipVw4lE6FcvZ1003771"        => 10.46, "uZtRe2L30agj3H8bgDL004390"        => 55.519, "692PI9kxt5aa9SWqz1E0495443467"    => 8.898, "2bw2e6eX1mITTTEe2vt000372"        => 2.494, "77hOyAh7WLsvGpWqDNg004476"        => 1.91, "JBNnprEZJG0mMdpY3MY008297"        => 21.953, "CiAPlmRjt6ws2zDhJlY008917"        => 1.94, "4cO9r9igrCsbYt3uWWk002859"        => 3.35, "Nezrog8lDr1dzNn5EGA0547198446"    => 5.47, "gNR4yPTHKQQYWWX70Wc0275279275"    => 3.915, "kB3MUA1z3d18sRVBRRo001442"        => 4.63, "4OKQfMIP3C8Rqm58kfK001024"        => 437.33, "joG2YmsawiWab9TYnGt0659103233"    => 4.96, "Q8KDcL0B1zmpqtYa8c70559447146"    => 5.914, "dMEiBiwpYcAwvGN475I0494400317"    => 30.175, "1yBFW7xD1cLUjj29nJg0670187246"    => 2.88, "dyha2FunppPEs6Co8Wz0561261030"    => 3.465, "9wpFIGITdWKsurzB6UG0219454821"    => 1.45, "WtyHz81YuyLaZganZje005154"        => 63.538, "1bZT1EwWAOOmAxu0Qb90278137690"    => 11.62, "aVECcP4wRkyptW4hfWU002613"        => 100.35, "fyzyjjOQSaAyEDO9wq90701501131"    => 2, "AAFznBbVJFwntq6BtTr022623684"     => 9.12, "VErmJnKfQwpdSaO6BCc091620444"     => 3, "4vxDreWlGIKbLTtgaGQ007777"        => 50.483, "2hTnxTNE2wCi6EnicIm004371"        => 1.94, "QW3kRN7DZ6LOLECEZRg004492"        => 3, "0rfi73CKFH1mWL4XfpP032066558"     => 395.121, "WcSkUIgJccqmVKPFStP006052"        => 1.91, "DfG3NVPLMGHtJOFZnKS013316907"     => 17.04, "82xNQ66kXvYyNZGOiQ9005834"        => 1.88, "srHISvf3MI1EqQZzMXQ001664"        => 1.94, "dChoghxkKH1ixNZZszP054422280"     => 2.94, "Qha1vc8M8d5M5TZerrW007593"        => 3.085, "DZc2bx6Bi5LZX2c2vnL04973804"      => 9.999, "r3tudsUdeaknNB6FNJI007235"        => 1.79, "4zhrbf52Y5FonAIJkj3007480"        => 1.112, "OD7zOhN9cwY5wUxHdZy006753"        => 1.94, "bCaoRu9oXsPV3FxG1Gx009919"        => 48.671, "R1AIIWcmZoencPOVjuy005824"        => 71.112, "z1avw7f4kwdpsptUhdF009620"        => 15.58, "eUj4BJKUfySjog73y1B026378159"     => 3, "EbApxZOg1KpxRtSIS9Y0348364212"    => 13.11, "ycoW3ZujonCDkf7WvXw009504"        => 1.47, "b9rkaLRfAt9jm1CGPJb014875280"     => 2.965, "ayl2mXlvhBUg8R5h6PT009566"        => 302.64, "5x86d8031qGKMX03Ijs004390"        => 14.868, "xctB7VbW2NxbyxFowsm021222568"     => 3.5, "KvcUOQmr6Vwv2tlHBPI0876429622"    => 96.013, "k6hUg0UNGSYqeM1rqlS001959"        => 9.16, "3twkV7lw26hbtdRsaFw006435"        => 2.29, "k8QSpjh07O4uRipzrRC0467147718"    => 5.52, "bpFLmyQeHDArSSLAvHC05561975"      => 11.38, "deKcR7PbZPcs7wFW8MC0114451136"    => 408.715, "WrontqeRhiTK6pPDARP0199135440"    => 2.82, "vdXlzTDmHt87I0887K0008600"        => 2, "UM52PQKqWoAhykQ5xZi0559193568"    => 1.295, "FJCZXoz8LNk4TtrDtIO0180387115"    => 2, "8cmHMWwmuSYqDTsXh5C00478"         => 3.5, "kpHO75cOs17v3DpOCjt073713280"     => 12, "1ZYgza9Xcx5Xbp4sZ6b073278790"     => 2, "gy5sSQihq8dyy0IrRH2004809"        => 2.35, "qPkaNoCsllTEFOR3KRL094610992"     => 1.47, "Ml8HGqNXEueUeZDpI6j0893267037"    => 94.408, "Hhe4ETaXiXMycZi4cHM0946151419"    => 1.94, "vgpnOo5PUgWHnpg7Pg80574360"       => 5, "L7vBelKzhZYaTx5hWKC0726209688"    => 2.88, "LNx9SaDvnI0c07cdAGp07993134"      => 7.94, "CqgSlOrczc2pe1gwJKx005266"        => 2, "PslpguHX3b5tpn6ktDM004027"        => 3.865, "Ll1E8aeIDA2E58qHyjM060034155"     => 2.94, "fATWg8RTyAGQdIeJ9Gr002614"        => 2.41, "d5lMTXc8Kv1i4PX2gs4004880"        => 2.41, "nfUSc4qBxFIdJPmj6N9006570"        => 2.365, "GkoayKlkHZAFF9nr3zX097868212"     => 2, "QVynHOcd2uXEmXXqANM006236"        => 2.73, "sbpMbzMF05AkaVgndMO004626"        => 22.706, "YAQOgq800WfGIlUBjLb042490735"     => 17.149, "iEntOb9ofHRbv1XAasF008233"        => 2.32, "g7dI629caD6OgCgse0y009751"        => 1.98
        ];

        $i = 2;
        foreach ($list as $user => $value) {
            $id        = "20190403000000000000" . (10000 + $i);
            $postFiled = [
                "to_user"       => $user,
                "amount"        => $value,
                "currency"      => "GXC",
                "remark"        => "资产清退",
                "outTransferNo" => $id,
                "pswd"          => "963852"
            ];
            $post      = json_encode($postFiled);
            $curl      = new \linslin\yii2\curl\Curl();
            $response  = $curl->setOption(CURLOPT_TIMEOUT, 60)
                    ->setOption(CURLOPT_SSL_VERIFYPEER, false)
                    ->setOption(CURLOPT_POST, true)->setRequestBody($post)->setHeaders([
                        'Content-Type'   => 'application/json',
                        'Content-Length' => strlen($post)
                    ])
                    ->post($url);
            $i++;
            echo "{$user}\t{$value}\t{$id}\t" . $response . "\n";
        }
    }

    public function runResult($cmd, $roundid, $turnid) {
        $bgtime    = time();
        $blockinfo = $this->getHash(); //尝试三次获取区块信息
        while (!$blockinfo || !isset($blockinfo['blockId']) || !$blockinfo['blockId']) {
            echo date('H:i:s') . " \t" . ($step) . " 再次尝试获取锁定时区块信息 \n";
            $blockinfo = $this->getHash();
            if (time() - $bgtime > 120) {
                TSendmail::sendWarningMailNow(["admin@luckyminer.one"], "error...", "获取区块信息超时1分钟，请关注。。。。。。");
            }
        }
        $blockid      = $blockinfo['blockId'];
        $locked_block = json_encode($blockinfo);
        $command      = $cmd->createCommand("update round_info set locked_block=:locked_block WHERE roundid=:roundid AND turnid=:turnid");
        $command->bindParam(':locked_block', $locked_block);
        $command->bindParam(':roundid', $roundid);
        $command->bindParam(':turnid', $turnid);
        $command->execute();
        //计算中奖结果（得到中奖盒子ID）
        $blockhash    = null;
        echo date('H:i:s') . " \t" . ($step++) . " 获取结算区（{$blockid}+1）块信息 \n";
        while (true) {
            $blockinfo = $this->getHash($blockid + 1);
            if ($blockinfo && isset($blockinfo['blockHash'])) {
                $settlement_block = json_encode($blockinfo);
                $blockhash        = $blockinfo['blockHash'];
                $command          = $cmd->createCommand("update round_info set settlement_block=:settlement_block WHERE roundid=:roundid AND turnid=:turnid");
                $command->bindParam(':settlement_block', $settlement_block);
                $command->bindParam(':roundid', $roundid);
                $command->bindParam(':turnid', $turnid);
                $command->execute();
                break;
            }
            if (time() - $bgtime > 120) {
                TSendmail::sendWarningMailNow(["admin@luckyminer.one"], "error...", "获取区块信息超时1分钟，请关注。。。。。。");
            }
            echo "have not get block info...sleep 1s \n";
            sleep(1);
        }
        $resultboxid = $this->crc16($blockhash);
        echo date('H:i:s') . " \t" . ($step++) . " 得到开奖结果{$resultboxid}\n";
        return $resultboxid;
    }

}
